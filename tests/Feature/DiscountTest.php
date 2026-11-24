<?php

namespace Tests\Feature;

use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscountTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;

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
    }

    /**
     * Admin dapat menambahkan tiket baru dengan diskon (harga coret).
     */
    public function test_admin_can_create_ticket_with_discount(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.tickets.store'), [
            'name'           => 'Tiket Promo Liburan',
            'description'    => 'Tiket promo spesial liburan sekolah.',
            'price'          => 40000,
            'original_price' => 50000, // Diskon 20%
            'stock'          => 200,
        ]);

        $response->assertRedirect(route('admin.tickets.index'));
        $this->assertDatabaseHas('tickets', [
            'name'           => 'Tiket Promo Liburan',
            'price'          => 40000,
            'original_price' => 50000,
        ]);

        $ticket = Ticket::where('name', 'Tiket Promo Liburan')->first();
        $this->assertTrue($ticket->hasDiscount());
        $this->assertEquals(20, $ticket->discount_percentage);
        $this->assertEquals(10000.0, $ticket->savings_amount);
    }

    /**
     * Validasi gagal jika harga coret (original_price) lebih kecil dari harga jual aktif.
     */
    public function test_admin_cannot_set_original_price_lower_than_price(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.tickets.store'), [
            'name'           => 'Tiket Salah Input',
            'description'    => 'Deskripsi tiket.',
            'price'          => 50000,
            'original_price' => 40000, // Salah: harga sebelum diskon lebih murah dari harga jual
            'stock'          => 100,
        ]);

        $response->assertSessionHasErrors(['original_price']);
    }

    /**
     * Pengunjung melihat harga coret dan badge diskon di katalog tiket.
     */
    public function test_customer_can_see_discount_badge_and_strikethrough_price(): void
    {
        $ticket = Ticket::create([
            'name'           => 'Tiket Promo Heboh',
            'description'    => 'Deskripsi tiket heboh.',
            'price'          => 40000,
            'original_price' => 50000,
            'stock'          => 100,
        ]);

        $response = $this->get(route('tickets.index'));

        $response->assertStatus(200);
        $response->assertSee('HEMAT 20%');
        $response->assertSee('Rp 50.000');
        $response->assertSee('Rp 40.000');
    }

    /**
     * Perhitungan total pesanan tiket tetap mengacu pada harga jual aktif (price).
     */
    public function test_order_calculation_uses_discounted_price(): void
    {
        $ticket = Ticket::create([
            'name'           => 'Tiket Promo Super',
            'description'    => 'Deskripsi tiket super.',
            'price'          => 40000,
            'original_price' => 50000,
            'stock'          => 50,
        ]);

        $response = $this->actingAs($this->customer)->post(route('customer.orders.store'), [
            'visit_date' => now()->addDays(5)->format('Y-m-d'),
            'items'      => [
                [
                    'ticket_id' => $ticket->id,
                    'quantity'  => 2,
                ],
            ],
        ]);

        $response->assertSessionHasNoErrors();
        // 2 tiket x Rp 40.000 = Rp 80.000
        $this->assertDatabaseHas('orders', [
            'user_id'     => $this->customer->id,
            'total_price' => 80000,
        ]);
    }

    /**
     * Admin dapat membuat paket sekolah dengan diskon per peserta.
     */
    public function test_admin_can_create_school_package_with_discount(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.school-packages.store'), [
            'name'                      => 'Paket Edukasi Promo Guru',
            'description'               => 'Paket studi wisata khusus.',
            'price_per_person'          => 60000,
            'original_price_per_person' => 80000, // Diskon 25%
            'minimum_participants'      => 30,
        ]);

        $response->assertRedirect(route('admin.school-packages.index'));

        $package = SchoolPackage::where('name', 'Paket Edukasi Promo Guru')->first();
        $this->assertTrue($package->hasDiscount());
        $this->assertEquals(25, $package->discount_percentage);
        $this->assertEquals(20000.0, $package->savings_per_person);
    }
}
