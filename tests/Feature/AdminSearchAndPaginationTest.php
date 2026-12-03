<?php

namespace Tests\Feature;

use App\Models\ETicket;
use App\Models\FacilitySlide;
use App\Models\Order;
use App\Models\Payment;
use App\Models\SchoolApplication;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSearchAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_admin_tickets_search_and_pagination(): void
    {
        Ticket::factory()->create(['name' => 'Tiket Wahana Air']);
        Ticket::factory()->count(11)->create(['name' => 'Tiket Reguler']);

        $this->actingAs($this->admin)
            ->get(route('admin.tickets.index', ['search' => 'Wahana Air']))
            ->assertStatus(200)
            ->assertSee('Tiket Wahana Air')
            ->assertDontSee('Tiket Reguler');

        $this->actingAs($this->admin)
            ->get(route('admin.tickets.index', ['per_page' => 10, 'page' => 2]))
            ->assertStatus(200)
            ->assertViewHas('tickets', fn ($paginator) => $paginator->count() === 2 && $paginator->total() === 12);
    }

    public function test_admin_school_packages_search_and_pagination(): void
    {
        SchoolPackage::factory()->create(['name' => 'Paket Outbound SD']);
        SchoolPackage::factory()->count(10)->create(['name' => 'Paket Edukasi Umum']);

        $this->actingAs($this->admin)
            ->get(route('admin.school-packages.index', ['search' => 'Outbound']))
            ->assertStatus(200)
            ->assertSee('Paket Outbound SD')
            ->assertDontSee('Paket Edukasi Umum');

        $this->actingAs($this->admin)
            ->get(route('admin.school-packages.index', ['per_page' => 10, 'page' => 2]))
            ->assertStatus(200)
            ->assertViewHas('packages', fn ($paginator) => $paginator->count() === 1 && $paginator->total() === 11);
    }

    public function test_admin_facility_slides_search_and_pagination(): void
    {
        FacilitySlide::create([
            'title' => 'Taman Kelinci',
            'caption' => 'Area interaksi satwa',
            'image' => 'kelinci.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        FacilitySlide::create([
            'title' => 'Kolam Renang',
            'caption' => 'Area bermain air',
            'image' => 'kolam.jpg',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.facility-slides.index', ['search' => 'Kelinci']))
            ->assertStatus(200)
            ->assertSee('Taman Kelinci')
            ->assertDontSee('Kolam Renang');
    }

    public function test_admin_orders_search_and_pagination(): void
    {
        $customerA = User::factory()->create(['name' => 'Andi Wijaya', 'role' => User::ROLE_CUSTOMER]);
        $customerB = User::factory()->create(['name' => 'Siti Aminah', 'role' => User::ROLE_CUSTOMER]);

        Order::factory()->create(['user_id' => $customerA->id, 'status' => Order::STATUS_PAID]);
        Order::factory()->create(['user_id' => $customerB->id, 'status' => Order::STATUS_PAID]);

        $this->actingAs($this->admin)
            ->get(route('admin.orders.index', ['search' => 'Andi Wijaya']))
            ->assertStatus(200)
            ->assertSee('Andi Wijaya')
            ->assertDontSee('Siti Aminah');
    }

    public function test_admin_school_applications_search(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $package = SchoolPackage::factory()->create();

        SchoolApplication::factory()->create([
            'user_id' => $customer->id,
            'school_package_id' => $package->id,
            'school_name' => 'SDN Rumpin 01',
        ]);
        SchoolApplication::factory()->create([
            'user_id' => $customer->id,
            'school_package_id' => $package->id,
            'school_name' => 'SMPN Bogor 02',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.school-applications.index', ['search' => 'Rumpin 01']))
            ->assertStatus(200)
            ->assertSee('SDN Rumpin 01')
            ->assertDontSee('SMPN Bogor 02');
    }

    public function test_admin_payments_search(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $order = Order::factory()->create(['user_id' => $customer->id]);

        Payment::create([
            'order_id' => $order->id,
            'transaction_id' => 'TRX-UNIQUE-999',
            'payment_method' => 'qris',
            'amount' => 50000,
            'payment_status' => Payment::STATUS_SUCCESS,
            'paid_at' => now(),
        ]);

        Payment::create([
            'order_id' => $order->id,
            'transaction_id' => 'TRX-OTHER-111',
            'payment_method' => 'bank_transfer',
            'amount' => 50000,
            'payment_status' => Payment::STATUS_PENDING,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.payments.index', ['search' => 'UNIQUE-999']))
            ->assertStatus(200)
            ->assertSee('TRX-UNIQUE-999')
            ->assertDontSee('TRX-OTHER-111');
    }

    public function test_admin_e_tickets_search_and_pagination(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $order = Order::factory()->create(['user_id' => $customer->id]);

        ETicket::create([
            'order_id' => $order->id,
            'ticket_code' => 'NPR-SEARCH0001',
            'issued_at' => now(),
            'status' => ETicket::STATUS_ACTIVE,
        ]);

        ETicket::create([
            'order_id' => $order->id,
            'ticket_code' => 'NPR-OTHER00002',
            'issued_at' => now(),
            'status' => ETicket::STATUS_ACTIVE,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.e-tickets.index', ['search' => 'SEARCH0001']))
            ->assertStatus(200)
            ->assertSee('NPR-SEARCH0001')
            ->assertDontSee('NPR-OTHER00002');
    }
}
