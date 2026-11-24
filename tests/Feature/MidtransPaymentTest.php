<?php

namespace Tests\Feature;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use App\Models\SchoolApplication;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;
    private string $serverKey = 'SB-Mid-server-TEST-KEY-12345';

    protected function setUp(): void
    {
        parent::setUp();

        // Pasang Server Key dummy untuk pengujian
        Config::set('midtrans.server_key', $this->serverKey);
        Config::set('midtrans.is_production', false);

        $this->customer = User::factory()->customer()->create([
            'email' => 'pembeli@example.com',
        ]);
    }

    /**
     * Helper untuk membuat payload notifikasi Midtrans lengkap dengan Signature Key yang valid.
     */
    private function createNotificationPayload(string $orderId, string $grossAmount, string $transactionStatus, string $statusCode = '200'): array
    {
        $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return [
            'order_id'           => $orderId,
            'status_code'        => $statusCode,
            'gross_amount'       => $grossAmount,
            'signature_key'      => $signatureKey,
            'transaction_status' => $transactionStatus,
            'transaction_id'     => 'TRX-' . uniqid(),
            'payment_type'       => 'bank_transfer',
            'fraud_status'       => 'accept',
        ];
    }

    public function test_pembayaran_paket_sekolah_diblokir_jika_status_belum_approved(): void
    {
        $package = SchoolPackage::factory()->create();
        $application = SchoolApplication::factory()->create([
            'user_id'           => $this->customer->id,
            'school_package_id' => $package->id,
            'status'            => 'pending', // Belum disetujui!
        ]);

        $response = $this->actingAs($this->customer)
            ->postJson(route('customer.school-applications.snap-token', $application));

        // Harus diblokir dengan 403
        $response->assertStatus(403);
        $response->assertJsonFragment([
            'error' => 'Pembayaran ditolak: Pengajuan sekolah belum disetujui (Approved) oleh Administrator.',
        ]);
    }

    public function test_webhook_notifikasi_sukses_mengubah_status_order_menjadi_paid_dan_menerbitkan_e_ticket(): void
    {
        $ticket = Ticket::factory()->create(['price' => 50000]);
        $order = Order::factory()->create([
            'user_id'     => $this->customer->id,
            'total_price' => 100000,
            'status'      => 'pending',
        ]);

        $payment = Payment::create([
            'order_id'              => $order->id,
            'school_application_id' => null,
            'amount'                => 100000,
            'payment_status'        => 'pending',
        ]);

        $midtransOrderId = "ORD-{$order->id}-" . time();
        $payload = $this->createNotificationPayload($midtransOrderId, '100000.00', 'settlement');

        // Kirim request ke webhook
        $response = $this->postJson(route('payment.notification'), $payload);

        $response->assertStatus(200);

        // 1. Status pesanan berubah menjadi paid
        $this->assertEquals('paid', $order->fresh()->status);

        // 2. Status pembayaran berubah menjadi success dan paid_at terisi
        $freshPayment = $payment->fresh();
        $this->assertEquals('success', $freshPayment->payment_status);
        $this->assertNotNull($freshPayment->paid_at);
        $this->assertEquals('bank_transfer', $freshPayment->payment_method);

        // 3. E-Ticket diterbitkan secara otomatis
        $this->assertDatabaseHas('e_tickets', [
            'order_id'              => $order->id,
            'school_application_id' => null,
            'status'                => 'active',
        ]);

        $eTicket = ETicket::where('order_id', $order->id)->first();
        $this->assertNotNull($eTicket);
        $this->assertStringStartsWith('NPR-', $eTicket->ticket_code);
    }

    public function test_webhook_notifikasi_ganda_bersifat_idempotent_dan_tidak_menerbitkan_e_ticket_dobel(): void
    {
        $order = Order::factory()->create([
            'user_id'     => $this->customer->id,
            'total_price' => 75000,
            'status'      => 'pending',
        ]);

        Payment::create([
            'order_id'       => $order->id,
            'amount'         => 75000,
            'payment_status' => 'pending',
        ]);

        $midtransOrderId = "ORD-{$order->id}-" . time();
        $payload = $this->createNotificationPayload($midtransOrderId, '75000.00', 'settlement');

        // Panggilan webhook pertama: sukses dan terbit e-ticket
        $this->postJson(route('payment.notification'), $payload)->assertStatus(200);
        $this->assertEquals(1, ETicket::where('order_id', $order->id)->count());

        // Panggilan webhook kedua (duplikat): harus tetap sukses (200) tapi e-ticket TIDAK boleh dobel
        $this->postJson(route('payment.notification'), $payload)->assertStatus(200);
        $this->assertEquals(1, ETicket::where('order_id', $order->id)->count());
    }

    public function test_webhook_dengan_signature_palsu_ditolak_oleh_server(): void
    {
        $order = Order::factory()->create(['status' => 'pending']);
        Payment::create(['order_id' => $order->id, 'amount' => 50000, 'payment_status' => 'pending']);

        $midtransOrderId = "ORD-{$order->id}-123";
        $payload = [
            'order_id'           => $midtransOrderId,
            'status_code'        => '200',
            'gross_amount'       => '50000.00',
            'signature_key'      => 'SIGNATURE_PALSU_HACKER',
            'transaction_status' => 'settlement',
        ];

        // Harus ditolak dengan status 403 Forbidden
        $response = $this->postJson(route('payment.notification'), $payload);

        $response->assertStatus(403);

        // Status pesanan tetap pending dan e-ticket tidak terbit
        $this->assertEquals('pending', $order->fresh()->status);
        $this->assertDatabaseMissing('e_tickets', ['order_id' => $order->id]);
    }

    public function test_status_order_yang_sudah_paid_tidak_boleh_berubah_lagi(): void
    {
        $order = Order::factory()->create(['status' => 'paid']);
        Payment::create(['order_id' => $order->id, 'amount' => 50000, 'payment_status' => 'success']);

        $midtransOrderId = "ORD-{$order->id}-999";
        // Notifikasi expire masuk setelah order sudah paid
        $payload = $this->createNotificationPayload($midtransOrderId, '50000.00', 'expire');

        $this->postJson(route('payment.notification'), $payload)->assertStatus(200);

        // Status order harus TETAP paid
        $this->assertEquals('paid', $order->fresh()->status);
    }

    public function test_webhook_sukses_untuk_pengajuan_sekolah_mengubah_status_dan_menerbitkan_e_ticket(): void
    {
        $package = SchoolPackage::factory()->create(['price_per_person' => 50000]);
        $application = SchoolApplication::factory()->create([
            'user_id'           => $this->customer->id,
            'school_package_id' => $package->id,
            'participant_count' => 50,
            'status'            => 'approved',
        ]);

        $payment = Payment::create([
            'order_id'              => null,
            'school_application_id' => $application->id,
            'amount'                => 2500000,
            'payment_status'        => 'pending',
        ]);

        $midtransOrderId = "SCH-{$application->id}-" . time();
        $payload = $this->createNotificationPayload($midtransOrderId, '2500000.00', 'settlement');

        $response = $this->postJson(route('payment.notification'), $payload);

        $response->assertStatus(200);

        // Status pengajuan berubah menjadi paid
        $this->assertEquals('paid', $application->fresh()->status);
        $this->assertEquals('success', $payment->fresh()->payment_status);

        // E-Ticket rombongan sekolah terbit
        $this->assertDatabaseHas('e_tickets', [
            'order_id'              => null,
            'school_application_id' => $application->id,
            'status'                => 'active',
        ]);
    }

    public function test_customer_dapat_memanggil_sinkronisasi_status_pembayaran_order(): void
    {
        $order = Order::factory()->create([
            'user_id'     => $this->customer->id,
            'total_price' => 50000,
            'status'      => 'pending',
        ]);

        $payment = Payment::create([
            'order_id'              => $order->id,
            'school_application_id' => null,
            'amount'                => 50000,
            'payment_status'        => 'pending',
            'transaction_id'        => "ORD-{$order->id}-" . time(),
        ]);

        $response = $this->actingAs($this->customer)
            ->postJson(route('customer.orders.sync-payment', $order), [
                'order_id' => $payment->transaction_id,
            ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['success', 'message', 'status']);
    }

    public function test_customer_lain_dilarang_mensinkronkan_pesanan_orang_lain(): void
    {
        $otherCustomer = User::factory()->customer()->create();
        $order = Order::factory()->create([
            'user_id'     => $this->customer->id,
            'total_price' => 50000,
            'status'      => 'pending',
        ]);

        $response = $this->actingAs($otherCustomer)
            ->postJson(route('customer.orders.sync-payment', $order));

        $response->assertStatus(403);
    }
}
