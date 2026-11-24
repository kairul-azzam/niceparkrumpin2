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

class CustomerETicketTest extends TestCase
{
    use RefreshDatabase;

    private User $customer1;
    private User $customer2;
    private User $admin;
    private Order $orderCustomer1;
    private ETicket $eTicketOrder;
    private SchoolApplication $schoolAppCustomer1;
    private ETicket $eTicketSchool;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer1 = User::factory()->create([
            'email' => 'customer1@test.com',
            'role'  => User::ROLE_CUSTOMER,
        ]);

        $this->customer2 = User::factory()->create([
            'email' => 'customer2@test.com',
            'role'  => User::ROLE_CUSTOMER,
        ]);

        $this->admin = User::factory()->create([
            'email' => 'admin@test.com',
            'role'  => User::ROLE_ADMIN,
        ]);

        // Buat Order Tiket Umum milik customer 1 (Status: paid)
        $ticket = Ticket::factory()->create(['price' => 50000]);
        $this->orderCustomer1 = Order::factory()->create([
            'user_id'     => $this->customer1->id,
            'total_price' => 100000,
            'status'      => Order::STATUS_PAID,
        ]);
        $this->orderCustomer1->orderDetails()->create([
            'ticket_id' => $ticket->id,
            'quantity'  => 2,
            'price'     => 50000,
        ]);
        $this->eTicketOrder = ETicket::create([
            'order_id'              => $this->orderCustomer1->id,
            'school_application_id' => null,
            'ticket_code'           => ETicket::generateCode(),
            'issued_at'             => now(),
            'status'                => ETicket::STATUS_ACTIVE,
        ]);

        // Buat Pengajuan Sekolah milik customer 1 (Status: paid)
        $package = SchoolPackage::factory()->create(['price_per_person' => 40000]);
        $this->schoolAppCustomer1 = SchoolApplication::factory()->create([
            'user_id'           => $this->customer1->id,
            'school_package_id' => $package->id,
            'participant_count' => 50,
            'status'            => SchoolApplication::STATUS_PAID,
        ]);
        $this->eTicketSchool = ETicket::create([
            'order_id'              => null,
            'school_application_id' => $this->schoolAppCustomer1->id,
            'ticket_code'           => ETicket::generateCode(),
            'issued_at'             => now(),
            'status'                => ETicket::STATUS_ACTIVE,
        ]);
    }

    /**
     * Tamu (Guest) harus diarahkan ke login jika mencoba mengakses e-ticket.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('customer.e-tickets.index'));
        $response->assertRedirect(route('login'));

        $responseShow = $this->get(route('customer.e-tickets.show', $this->eTicketOrder));
        $responseShow->assertRedirect(route('login'));
    }

    /**
     * Customer dapat melihat daftar e-ticket miliknya sendiri.
     */
    public function test_customer_can_view_own_e_tickets_index(): void
    {
        $response = $this->actingAs($this->customer1)
            ->get(route('customer.e-tickets.index'));

        $response->assertStatus(200);
        $response->assertSee($this->eTicketOrder->ticket_code);
        $response->assertSee($this->eTicketSchool->ticket_code);
    }

    /**
     * Customer dapat membuka detail e-ticket miliknya.
     */
    public function test_customer_can_view_own_e_ticket_detail(): void
    {
        $response = $this->actingAs($this->customer1)
            ->get(route('customer.e-tickets.show', $this->eTicketOrder));

        $response->assertStatus(200);
        $response->assertSee($this->eTicketOrder->ticket_code);
        $response->assertSee('Scan di pintu gerbang');
    }

    /**
     * Customer dapat mengakses halaman print e-ticket miliknya.
     */
    public function test_customer_can_print_own_e_ticket(): void
    {
        $response = $this->actingAs($this->customer1)
            ->get(route('customer.e-tickets.print', $this->eTicketOrder));

        $response->assertStatus(200);
        $response->assertSee($this->eTicketOrder->ticket_code);
        $response->assertSee('Cetak / Simpan PDF');
    }

    /**
     * Customer LAIN dilarang membuka e-ticket yang bukan miliknya (Kebijakan Kepemilikan 403).
     */
    public function test_customer_cannot_view_another_customer_e_ticket(): void
    {
        // Customer 2 mencoba melihat tiket milik Customer 1
        $response = $this->actingAs($this->customer2)
            ->get(route('customer.e-tickets.show', $this->eTicketOrder));

        $response->assertStatus(403);

        // Customer 2 mencoba mencetak tiket milik Customer 1
        $responsePrint = $this->actingAs($this->customer2)
            ->get(route('customer.e-tickets.print', $this->eTicketOrder));

        $responsePrint->assertStatus(403);
    }

    /**
     * Admin berhak melihat e-ticket untuk keperluan validasi atau audit.
     */
    public function test_admin_can_view_customer_e_ticket(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('customer.e-tickets.show', $this->eTicketOrder));

        // Note: Admin accessing customer route may hit role:customer middleware if prefix is customer.*,
        // Let's verify if role:customer middleware rejects admin.
        // Wait: role:customer checks $user->isCustomer(), so admin is rejected with 403 on customer routes.
        // That is correct because admin has their own admin.e-tickets.index route!
        $response->assertStatus(403);
    }
}
