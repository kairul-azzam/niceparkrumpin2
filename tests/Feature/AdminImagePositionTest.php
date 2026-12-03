<?php

namespace Tests\Feature;

use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminImagePositionTest extends TestCase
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

    public function test_admin_can_set_and_update_ticket_image_position(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.tickets.store'), [
                'name' => 'Tiket Posisi Atas',
                'description' => 'Deskripsi tiket',
                'price' => 30000,
                'stock' => 50,
                'image_position' => '50% 15%',
            ])
            ->assertRedirect(route('admin.tickets.index'));

        $ticket = Ticket::where('name', 'Tiket Posisi Atas')->firstOrFail();
        $this->assertSame('50% 15%', $ticket->image_position);

        $this->actingAs($this->admin)
            ->put(route('admin.tickets.update', $ticket), [
                'name' => 'Tiket Posisi Atas',
                'description' => 'Deskripsi tiket',
                'price' => 30000,
                'stock' => 50,
                'image_position' => '50% 80%',
            ])
            ->assertRedirect(route('admin.tickets.index'));

        $this->assertSame('50% 80%', $ticket->fresh()->image_position);
    }

    public function test_admin_can_set_and_update_school_package_image_position(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.school-packages.store'), [
                'name' => 'Paket Posisi Fokus',
                'description' => 'Deskripsi paket',
                'price_per_person' => 45000,
                'minimum_participants' => 25,
                'image_position' => '50% 10%',
            ])
            ->assertRedirect(route('admin.school-packages.index'));

        $package = SchoolPackage::where('name', 'Paket Posisi Fokus')->firstOrFail();
        $this->assertSame('50% 10%', $package->image_position);

        $this->actingAs($this->admin)
            ->put(route('admin.school-packages.update', $package), [
                'name' => 'Paket Posisi Fokus',
                'description' => 'Deskripsi paket',
                'price_per_person' => 45000,
                'minimum_participants' => 25,
                'image_position' => '25% 75%',
            ])
            ->assertRedirect(route('admin.school-packages.index'));

        $this->assertSame('25% 75%', $package->fresh()->image_position);
    }

    public function test_invalid_image_position_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.tickets.store'), [
                'name' => 'Tiket Invalid Pos',
                'description' => 'Deskripsi',
                'price' => 30000,
                'stock' => 10,
                'image_position' => 'invalid-value;<script>',
            ])
            ->assertSessionHasErrors(['image_position']);
    }
}
