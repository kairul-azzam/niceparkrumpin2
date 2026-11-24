<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\SchoolApplication;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->customer = User::factory()->customer()->create();
    }

    // ==========================================
    // 1. PENGUJIAN CRUD TIKET UMUM
    // ==========================================

    public function test_admin_dapat_melihat_daftar_tiket(): void
    {
        Ticket::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.tickets.index'));

        $response->assertStatus(200);
        $response->assertSee('Kelola Tiket Umum');
    }

    public function test_admin_dapat_menambahkan_tiket_baru(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.tickets.store'), [
            'name'        => 'Tiket Masuk Wahana Air',
            'description' => 'Akses kolam renang dan seluncuran air.',
            'price'       => 45000,
            'stock'       => 250,
        ]);

        $response->assertRedirect(route('admin.tickets.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tickets', [
            'name'  => 'Tiket Masuk Wahana Air',
            'price' => 45000,
            'stock' => 250,
        ]);
    }

    public function test_tambah_tiket_gagal_jika_validasi_tidak_terpenuhi(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.tickets.store'), [
            'name'        => '', // Kosong
            'description' => '',
            'price'       => -5000, // Negatif
            'stock'       => 'bukan-angka',
        ]);

        $response->assertSessionHasErrors(['name', 'description', 'price', 'stock']);
    }

    public function test_admin_dapat_mengubah_data_tiket(): void
    {
        $ticket = Ticket::factory()->create([
            'name'  => 'Tiket Lama',
            'price' => 30000,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.tickets.update', $ticket), [
            'name'        => 'Tiket Diperbarui',
            'description' => 'Deskripsi baru.',
            'price'       => 35000,
            'stock'       => 150,
        ]);

        $response->assertRedirect(route('admin.tickets.index'));
        $this->assertDatabaseHas('tickets', [
            'id'    => $ticket->id,
            'name'  => 'Tiket Diperbarui',
            'price' => 35000,
        ]);
    }

    public function test_admin_dapat_menghapus_tiket_yang_belum_pernah_dipesan(): void
    {
        $ticket = Ticket::factory()->create(['name' => 'Tiket Uji Hapus']);

        $response = $this->actingAs($this->admin)->delete(route('admin.tickets.destroy', $ticket));

        $response->assertRedirect(route('admin.tickets.index'));
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_tiket_tidak_bisa_dihapus_jika_sudah_pernah_dipesan(): void
    {
        $ticket = Ticket::factory()->create();
        $order = Order::factory()->create();
        OrderDetail::create([
            'order_id'  => $order->id,
            'ticket_id' => $ticket->id,
            'quantity'  => 2,
            'price'     => $ticket->price,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.tickets.destroy', $ticket));

        $response->assertSessionHas('error');
        // Pastikan tiket masih ada di database
        $this->assertDatabaseHas('tickets', ['id' => $ticket->id]);
    }

    // ==========================================
    // 2. PENGUJIAN CRUD PAKET SEKOLAH
    // ==========================================

    public function test_admin_dapat_melihat_daftar_paket_sekolah(): void
    {
        SchoolPackage::factory()->count(2)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.school-packages.index'));

        $response->assertStatus(200);
        $response->assertSee('Kelola Paket Kunjungan Sekolah');
    }

    public function test_admin_dapat_menambahkan_paket_sekolah_baru(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.school-packages.store'), [
            'name'                 => 'Paket Agrowisata Cilik',
            'description'          => 'Belajar menanam padi dan memetik buah.',
            'price_per_person'     => 55000,
            'minimum_participants' => 25,
        ]);

        $response->assertRedirect(route('admin.school-packages.index'));
        $this->assertDatabaseHas('school_packages', [
            'name'                 => 'Paket Agrowisata Cilik',
            'price_per_person'     => 55000,
            'minimum_participants' => 25,
        ]);
    }

    public function test_admin_dapat_mengubah_paket_sekolah(): void
    {
        $package = SchoolPackage::factory()->create();

        $response = $this->actingAs($this->admin)->put(route('admin.school-packages.update', $package), [
            'name'                 => 'Paket Nama Baru',
            'description'          => 'Deskripsi paket baru.',
            'price_per_person'     => 70000,
            'minimum_participants' => 30,
        ]);

        $response->assertRedirect(route('admin.school-packages.index'));
        $this->assertDatabaseHas('school_packages', [
            'id'   => $package->id,
            'name' => 'Paket Nama Baru',
        ]);
    }

    public function test_paket_sekolah_tidak_bisa_dihapus_jika_memiliki_pengajuan(): void
    {
        $package = SchoolPackage::factory()->create();
        SchoolApplication::factory()->create(['school_package_id' => $package->id]);

        $response = $this->actingAs($this->admin)->delete(route('admin.school-packages.destroy', $package));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('school_packages', ['id' => $package->id]);
    }

    // ==========================================
    // 3. PENGUJIAN OTORISASI
    // ==========================================

    public function test_customer_dilarang_mengakses_crud_tiket_dan_paket(): void
    {
        // Akses daftar tiket admin
        $this->actingAs($this->customer)
            ->get(route('admin.tickets.index'))
            ->assertStatus(403);

        // Akses tambah tiket
        $this->actingAs($this->customer)
            ->post(route('admin.tickets.store'), [
                'name' => 'Hack Ticket',
            ])
            ->assertStatus(403);

        // Akses paket sekolah admin
        $this->actingAs($this->customer)
            ->get(route('admin.school-packages.index'))
            ->assertStatus(403);
    }
}
