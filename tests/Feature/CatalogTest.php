<?php

namespace Tests\Feature;

use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengunjung_dapat_melihat_halaman_beranda_dengan_cuplikan_tiket_dan_paket(): void
    {
        $ticket = Ticket::factory()->create(['name' => 'Tiket Uji Beranda', 'stock' => 100]);
        $package = SchoolPackage::factory()->create(['name' => 'Paket Uji Beranda']);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('The Nice Park');
        $response->assertSee('Tiket Uji Beranda');
        $response->assertSee('Paket Uji Beranda');
    }

    public function test_pengunjung_dapat_melihat_katalog_tiket_umum(): void
    {
        $tickets = Ticket::factory()->count(3)->create();

        $response = $this->get(route('tickets.index'));

        $response->assertStatus(200);
        $response->assertSee('Katalog Tiket Masuk Umum');
        foreach ($tickets as $ticket) {
            $response->assertSee($ticket->name);
        }
    }

    public function test_pengunjung_dapat_melihat_detail_tiket_umum(): void
    {
        $ticket = Ticket::factory()->create([
            'name'        => 'Tiket Masuk Spesial',
            'description' => 'Akses seluruh wahana permainan air.',
            'price'       => 50000,
            'stock'       => 150,
        ]);

        $response = $this->get(route('tickets.show', $ticket));

        $response->assertStatus(200);
        $response->assertSee('Tiket Masuk Spesial');
        $response->assertSee('Akses seluruh wahana permainan air.');
        $response->assertSee('50.000');
        $response->assertSee('150 tiket');
    }

    public function test_detail_tiket_tidak_ditemukan_menghasilkan_404(): void
    {
        $response = $this->get('/tickets/999999');

        $response->assertStatus(404);
    }

    public function test_pengunjung_dapat_melihat_katalog_paket_sekolah(): void
    {
        $packages = SchoolPackage::factory()->count(2)->create();

        $response = $this->get(route('school-packages.index'));

        $response->assertStatus(200);
        $response->assertSee('Katalog Paket Kunjungan Sekolah');
        foreach ($packages as $pkg) {
            $response->assertSee($pkg->name);
        }
    }

    public function test_pengunjung_dapat_melihat_detail_paket_sekolah(): void
    {
        $package = SchoolPackage::factory()->create([
            'name'                 => 'Paket Edukasi Biologi',
            'description'          => 'Program belajar flora dan fauna langka.',
            'price_per_person'     => 60000,
            'minimum_participants' => 35,
        ]);

        $response = $this->get(route('school-packages.show', $package));

        $response->assertStatus(200);
        $response->assertSee('Paket Edukasi Biologi');
        $response->assertSee('Program belajar flora dan fauna langka.');
        $response->assertSee('60.000');
        $response->assertSee('35 Siswa');
    }

    public function test_detail_paket_sekolah_tidak_ditemukan_menghasilkan_404(): void
    {
        $response = $this->get('/school-packages/999999');

        $response->assertStatus(404);
    }

    public function test_customer_yang_login_melihat_tombol_pesan_pada_detail_tiket(): void
    {
        $customer = User::factory()->customer()->create();
        $ticket = Ticket::factory()->create(['stock' => 50]);

        $response = $this->actingAs($customer)->get(route('tickets.show', $ticket));

        $response->assertStatus(200);
        $response->assertSee('Lanjut Pesan Tiket Ini');
    }

    public function test_customer_yang_login_melihat_tombol_ajukan_pada_detail_paket(): void
    {
        $customer = User::factory()->customer()->create();
        $package = SchoolPackage::factory()->create();

        $response = $this->actingAs($customer)->get(route('school-packages.show', $package));

        $response->assertStatus(200);
        $response->assertSee('Ajukan Paket Sekolah Ini');
    }
}
