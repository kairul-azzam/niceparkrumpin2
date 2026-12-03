<?php

namespace Tests\Feature;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\SchoolApplication;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTicketScanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private ETicket $orderTicket;
    private ETicket $schoolTicket;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->customer = User::factory()->create([
            'name' => 'Budi Santoso',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $ticket = Ticket::factory()->create([
            'name'  => 'Tiket Masuk Dewasa',
            'price' => 35000,
        ]);

        $order = Order::factory()->create([
            'user_id'     => $this->customer->id,
            'total_price' => 70000,
            'visit_date'  => now()->toDateString(),
            'status'      => Order::STATUS_PAID,
        ]);

        $order->orderDetails()->create([
            'ticket_id' => $ticket->id,
            'quantity'  => 2,
            'price'     => 35000,
        ]);

        $this->orderTicket = ETicket::create([
            'order_id'              => $order->id,
            'school_application_id' => null,
            'ticket_code'           => 'NPR-ORDER12345',
            'issued_at'             => now(),
            'status'                => ETicket::STATUS_ACTIVE,
        ]);

        $package = SchoolPackage::factory()->create([
            'name'             => 'Paket Edukasi Alam',
            'price_per_person' => 25000,
        ]);

        $schoolApp = SchoolApplication::factory()->create([
            'user_id'            => $this->customer->id,
            'school_package_id'  => $package->id,
            'school_name'        => 'SDN Rumpin 01',
            'responsible_person' => 'Ibu Sari',
            'participant_count'  => 40,
            'visit_date'         => now()->addDay()->toDateString(),
            'status'             => SchoolApplication::STATUS_PAID,
        ]);

        $this->schoolTicket = ETicket::create([
            'order_id'              => null,
            'school_application_id' => $schoolApp->id,
            'ticket_code'           => 'NPR-SCHOOL6789',
            'issued_at'             => now(),
            'status'                => ETicket::STATUS_ACTIVE,
        ]);
    }

    public function test_guest_and_customer_cannot_access_admin_scan_endpoints(): void
    {
        $this->get(route('admin.e-tickets.scan'))
            ->assertRedirect(route('login'));

        $this->actingAs($this->customer)
            ->get(route('admin.e-tickets.scan'))
            ->assertStatus(403);

        $this->actingAs($this->customer)
            ->postJson(route('admin.e-tickets.scan.lookup'), [
                'ticket_code' => $this->orderTicket->ticket_code,
            ])
            ->assertStatus(403);

        $this->actingAs($this->customer)
            ->postJson(route('admin.e-tickets.scan.checkin'), [
                'ticket_code' => $this->orderTicket->ticket_code,
            ])
            ->assertStatus(403);
    }

    public function test_admin_can_view_qr_scan_page(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.e-tickets.scan'));

        $response->assertStatus(200);
        $response->assertSee('Scan QR Code E-Ticket');
        $response->assertSee('Scan Kamera');
        $response->assertSee('Upload File QR');
    }

    public function test_admin_can_lookup_active_order_and_school_tickets(): void
    {
        $orderResponse = $this->actingAs($this->admin)
            ->postJson(route('admin.e-tickets.scan.lookup'), [
                'ticket_code' => '  npr-order12345  ',
            ]);

        $orderResponse->assertStatus(200)
            ->assertJson([
                'found'  => true,
                'ticket' => [
                    'ticket_code' => 'NPR-ORDER12345',
                    'status'      => 'active',
                    'type'        => 'order',
                    'holder_name' => 'Budi Santoso',
                    'items'       => ['2x Tiket Masuk Dewasa'],
                ],
            ]);

        $schoolResponse = $this->actingAs($this->admin)
            ->postJson(route('admin.e-tickets.scan.lookup'), [
                'ticket_code' => 'NPR-SCHOOL6789',
            ]);

        $schoolResponse->assertStatus(200)
            ->assertJson([
                'found'  => true,
                'ticket' => [
                    'ticket_code'        => 'NPR-SCHOOL6789',
                    'status'             => 'active',
                    'type'               => 'school',
                    'holder_name'        => 'SDN Rumpin 01',
                    'responsible_person' => 'Ibu Sari',
                    'items'              => ['Paket Edukasi Alam (40 Siswa)'],
                ],
            ]);
    }

    public function test_admin_lookup_returns_404_for_unknown_ticket_code(): void
    {
        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.e-tickets.scan.lookup'), [
                'ticket_code' => 'NPR-TIDAKADA00',
            ]);

        $response->assertStatus(404)
            ->assertJson([
                'found' => false,
            ]);
    }

    public function test_admin_can_checkin_active_ticket_and_cannot_checkin_twice(): void
    {
        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.e-tickets.scan.checkin'), [
                'ticket_code' => $this->orderTicket->ticket_code,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'ticket'  => [
                    'ticket_code' => 'NPR-ORDER12345',
                    'status'      => 'used',
                ],
            ]);

        $this->assertDatabaseHas('e_tickets', [
            'id'     => $this->orderTicket->id,
            'status' => ETicket::STATUS_USED,
        ]);

        // Second check-in attempt must be rejected
        $secondResponse = $this->actingAs($this->admin)
            ->postJson(route('admin.e-tickets.scan.checkin'), [
                'ticket_code' => $this->orderTicket->ticket_code,
            ]);

        $secondResponse->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);
    }

    public function test_admin_cannot_checkin_cancelled_ticket(): void
    {
        $this->orderTicket->update(['status' => ETicket::STATUS_CANCELLED]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.e-tickets.scan.checkin'), [
                'ticket_code' => $this->orderTicket->ticket_code,
            ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);

        $this->assertDatabaseHas('e_tickets', [
            'id'     => $this->orderTicket->id,
            'status' => ETicket::STATUS_CANCELLED,
        ]);
    }

    public function test_customer_e_ticket_show_view_contains_local_qr_container(): void
    {
        $response = $this->actingAs($this->customer)
            ->get(route('customer.e-tickets.show', $this->orderTicket));

        $response->assertStatus(200);
        $response->assertSee('data-qr-value="NPR-ORDER12345"', false);
        $response->assertSee('data-qr-download="NPR-ORDER12345"', false);
    }
}
