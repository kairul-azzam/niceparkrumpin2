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
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Order $order;
    private Payment $payment;
    private ETicket $eTicket;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@test.com',
            'role'  => User::ROLE_ADMIN,
        ]);

        $this->customer = User::factory()->create([
            'email' => 'customer@test.com',
            'role'  => User::ROLE_CUSTOMER,
        ]);

        $ticket = Ticket::factory()->create(['price' => 50000]);

        $this->order = Order::factory()->create([
            'user_id'     => $this->customer->id,
            'total_price' => 100000,
            'status'      => Order::STATUS_PAID,
        ]);

        $this->order->orderDetails()->create([
            'ticket_id' => $ticket->id,
            'quantity'  => 2,
            'price'     => 50000,
        ]);

        $this->payment = Payment::create([
            'order_id'              => $this->order->id,
            'school_application_id' => null,
            'transaction_id'        => 'TRX-TEST-001',
            'payment_method'        => 'gopay',
            'amount'                => 100000,
            'payment_status'        => Payment::STATUS_SUCCESS,
            'paid_at'               => now(),
        ]);

        $this->eTicket = ETicket::create([
            'order_id'              => $this->order->id,
            'school_application_id' => null,
            'ticket_code'           => ETicket::generateCode(),
            'issued_at'             => now(),
            'status'                => ETicket::STATUS_ACTIVE,
        ]);
    }

    /**
     * Customer tidak boleh mengakses dashboard atau modul admin (403 Forbidden).
     */
    public function test_customer_cannot_access_admin_dashboard_or_management_routes(): void
    {
        $routes = [
            route('admin.dashboard'),
            route('admin.orders.index'),
            route('admin.orders.show', $this->order),
            route('admin.payments.index'),
            route('admin.e-tickets.index'),
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($this->customer)->get($route);
            $response->assertStatus(403);
        }
    }

    /**
     * Admin dapat melihat dashboard dengan data metrik yang benar.
     */
    public function test_admin_can_view_dashboard_with_metrics(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('totalRevenue', 100000.0);
        $response->assertViewHas('totalOrders', 1);
        $response->assertViewHas('paidOrders', 1);
        $response->assertViewHas('totalETickets', 1);
        $response->assertSee('Ringkasan Operasional');
    }

    /**
     * Admin dapat melihat daftar pesanan tiket umum.
     */
    public function test_admin_can_view_orders_list_and_detail(): void
    {
        // 1. Index orders
        $response = $this->actingAs($this->admin)->get(route('admin.orders.index'));
        $response->assertStatus(200);
        $response->assertSee($this->customer->name);
        $response->assertSee('#ORD-' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT));

        // 2. Filter status
        $responsePaid = $this->actingAs($this->admin)->get(route('admin.orders.index', ['status' => 'paid']));
        $responsePaid->assertStatus(200);
        $responsePaid->assertSee($this->customer->name);

        // 3. Show detail order
        $responseShow = $this->actingAs($this->admin)->get(route('admin.orders.show', $this->order));
        $responseShow->assertStatus(200);
        $responseShow->assertSee($this->customer->name);
        $responseShow->assertSee('Rp 100.000');
    }

    /**
     * Admin dapat memantau daftar status pembayaran.
     */
    public function test_admin_can_view_payments_list_and_filter(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.payments.index'));
        $response->assertStatus(200);
        $response->assertSee('TRX-TEST-001');
        $response->assertSee('gopay');

        // Filter success
        $responseSuccess = $this->actingAs($this->admin)->get(route('admin.payments.index', ['status' => 'success']));
        $responseSuccess->assertStatus(200);
        $responseSuccess->assertSee('TRX-TEST-001');
    }

    /**
     * Admin dapat melihat daftar e-ticket terbit.
     */
    public function test_admin_can_view_e_tickets_list(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.e-tickets.index'));
        $response->assertStatus(200);
        $response->assertSee($this->eTicket->ticket_code);
    }

    /**
     * Petugas Admin dapat memvalidasi check-in masuk gerbang (mengubah status ke used).
     */
    public function test_admin_can_update_e_ticket_status_to_used(): void
    {
        $this->assertEquals(ETicket::STATUS_ACTIVE, $this->eTicket->status);

        $response = $this->actingAs($this->admin)
            ->patch(route('admin.e-tickets.update-status', $this->eTicket), [
                'status' => ETicket::STATUS_USED,
            ]);

        $response->assertSessionHas('success');
        $this->assertEquals(ETicket::STATUS_USED, $this->eTicket->fresh()->status);
    }

    /**
     * Petugas Admin dapat mereset status e-ticket kembali ke active jika diperlukan.
     */
    public function test_admin_can_reset_e_ticket_status_to_active(): void
    {
        $this->eTicket->update(['status' => ETicket::STATUS_USED]);

        $response = $this->actingAs($this->admin)
            ->patch(route('admin.e-tickets.update-status', $this->eTicket), [
                'status' => ETicket::STATUS_ACTIVE,
            ]);

        $response->assertSessionHas('success');
        $this->assertEquals(ETicket::STATUS_ACTIVE, $this->eTicket->fresh()->status);
    }
}
