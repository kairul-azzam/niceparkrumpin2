<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTicketTest extends TestCase
{
    use RefreshDatabase;

    private User $customer1;
    private User $customer2;
    private Ticket $ticketAdult;
    private Ticket $ticketChild;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer1 = User::factory()->customer()->create([
            'name'  => 'Budi Customer',
            'email' => 'budi@example.com',
        ]);

        $this->customer2 = User::factory()->customer()->create([
            'name'  => 'Siti Customer',
            'email' => 'siti@example.com',
        ]);

        $this->ticketAdult = Ticket::factory()->create([
            'name'  => 'Tiket Dewasa',
            'price' => 50000,
            'stock' => 100,
        ]);

        $this->ticketChild = Ticket::factory()->create([
            'name'  => 'Tiket Anak',
            'price' => 30000,
            'stock' => 50,
        ]);
    }

    public function test_customer_dapat_melihat_halaman_form_pemesanan_tiket(): void
    {
        $response = $this->actingAs($this->customer1)->get(route('customer.orders.create'));

        $response->assertStatus(200);
        $response->assertSee('Pemesanan Tiket Masuk Umum');
        $response->assertSee('Tiket Dewasa');
        $response->assertSee('Tiket Anak');
    }

    public function test_guest_diarahkan_ke_login_saat_mencoba_memesan_tiket(): void
    {
        $response = $this->get(route('customer.orders.create'));

        $response->assertRedirect(route('login'));
    }

    public function test_customer_berhasil_memesan_tiket_dan_total_dihitung_murni_di_server(): void
    {
        $visitDate = now()->addDays(5)->format('Y-m-d');

        // Memesan 2 tiket dewasa (@50.000) dan 3 tiket anak (@30.000)
        // Total harus: (2 * 50.000) + (3 * 30.000) = 100.000 + 90.000 = 190.000
        $response = $this->actingAs($this->customer1)->post(route('customer.orders.store'), [
            'visit_date' => $visitDate,
            'items'      => [
                ['ticket_id' => $this->ticketAdult->id, 'quantity' => 2],
                ['ticket_id' => $this->ticketChild->id, 'quantity' => 3],
            ],
        ]);

        // Cek redirect ke halaman invoice pesanan
        $order = Order::where('user_id', $this->customer1->id)->latest()->first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('customer.orders.show', $order));

        // 1. Verifikasi total_price dihitung tepat 190.000 oleh server
        $this->assertEquals(190000, (int) $order->total_price);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals($visitDate, $order->visit_date->format('Y-m-d'));

        // 2. Verifikasi rincian tersimpan di order_details
        $this->assertDatabaseHas('order_details', [
            'order_id'  => $order->id,
            'ticket_id' => $this->ticketAdult->id,
            'quantity'  => 2,
            'price'     => 50000,
        ]);
        $this->assertDatabaseHas('order_details', [
            'order_id'  => $order->id,
            'ticket_id' => $this->ticketChild->id,
            'quantity'  => 3,
            'price'     => 30000,
        ]);

        // 3. Verifikasi pengurangan stok tiket aman di database
        $this->assertEquals(98, $this->ticketAdult->fresh()->stock); // 100 - 2
        $this->assertEquals(47, $this->ticketChild->fresh()->stock); // 50 - 3

        // 4. Verifikasi payment berstatus pending dibuat otomatis
        $this->assertDatabaseHas('payments', [
            'order_id'              => $order->id,
            'school_application_id' => null,
            'amount'                => 190000,
            'payment_status'        => 'pending',
        ]);
    }

    public function test_pemesanan_gagal_jika_tanggal_kunjungan_di_masa_lalu(): void
    {
        $pastDate = now()->subDays(2)->format('Y-m-d');

        $response = $this->actingAs($this->customer1)->post(route('customer.orders.store'), [
            'visit_date' => $pastDate,
            'items'      => [
                ['ticket_id' => $this->ticketAdult->id, 'quantity' => 1],
            ],
        ]);

        $response->assertSessionHasErrors('visit_date');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_pemesanan_gagal_jika_jumlah_tiket_melebihi_stok(): void
    {
        $response = $this->actingAs($this->customer1)->post(route('customer.orders.store'), [
            'visit_date' => now()->addDays(3)->format('Y-m-d'),
            'items'      => [
                ['ticket_id' => $this->ticketChild->id, 'quantity' => 999], // Stok hanya 50
            ],
        ]);

        $response->assertSessionHasErrors('items.0.quantity');
        $this->assertDatabaseCount('orders', 0);
        // Stok tidak berubah
        $this->assertEquals(50, $this->ticketChild->fresh()->stock);
    }

    public function test_pemesanan_gagal_jika_semua_kuantitas_tiket_nol(): void
    {
        $response = $this->actingAs($this->customer1)->post(route('customer.orders.store'), [
            'visit_date' => now()->addDays(3)->format('Y-m-d'),
            'items'      => [
                ['ticket_id' => $this->ticketAdult->id, 'quantity' => 0],
                ['ticket_id' => $this->ticketChild->id, 'quantity' => 0],
            ],
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_customer_dilarang_melihat_pesanan_milik_customer_lain(): void
    {
        // Customer 1 membuat pesanan
        $orderCustomer1 = Order::factory()->create([
            'user_id' => $this->customer1->id,
        ]);

        // Customer 2 mencoba membuka pesanan milik Customer 1
        $response = $this->actingAs($this->customer2)->get(route('customer.orders.show', $orderCustomer1));

        // Harus ditolak dengan status 403 Forbidden
        $response->assertStatus(403);
    }

    public function test_customer_dapat_melihat_pesanan_miliknya_sendiri(): void
    {
        $order = Order::factory()->create([
            'user_id' => $this->customer1->id,
        ]);

        $response = $this->actingAs($this->customer1)->get(route('customer.orders.show', $order));

        $response->assertStatus(200);
        $response->assertSee('Faktur Pemesanan Tiket');
    }

    public function test_customer_hanya_melihat_daftar_pesanan_miliknya_di_riwayat(): void
    {
        // Pesanan milik Customer 1
        $order1 = Order::factory()->create(['user_id' => $this->customer1->id]);
        // Pesanan milik Customer 2
        $order2 = Order::factory()->create(['user_id' => $this->customer2->id]);

        $response = $this->actingAs($this->customer1)->get(route('customer.orders.index'));

        $response->assertStatus(200);
        $response->assertSee('#ORD-' . str_pad($order1->id, 5, '0', STR_PAD_LEFT));
        $response->assertDontSee('#ORD-' . str_pad($order2->id, 5, '0', STR_PAD_LEFT));
    }
}
