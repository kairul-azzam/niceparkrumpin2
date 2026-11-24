<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test menampilkan halaman registrasi.
     */
    public function test_halaman_registrasi_dapat_dibuka(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Buat Akun Pengunjung');
    }

    /**
     * Test proses registrasi pelanggan baru.
     */
    public function test_pelanggan_dapat_mendaftar_dan_otomatis_memiliki_role_customer(): void
    {
        $response = $this->post(route('register.store'), [
            'name'                  => 'Rian Pratama',
            'email'                 => 'rian@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        // Pastikan tersimpan di database dengan role customer
        $this->assertDatabaseHas('users', [
            'email' => 'rian@example.com',
            'role'  => 'customer',
        ]);
    }

    /**
     * Test validasi registrasi (password konfirmasi tidak cocok).
     */
    public function test_registrasi_gagal_jika_konfirmasi_password_tidak_cocok(): void
    {
        $response = $this->post(route('register.store'), [
            'name'                  => 'Rian Pratama',
            'email'                 => 'rian@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'berbeda456',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    /**
     * Test menampilkan halaman login.
     */
    public function test_halaman_login_dapat_dibuka(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Selamat Datang Kembali');
    }

    /**
     * Test login customer yang berhasil.
     */
    public function test_customer_dapat_login_dengan_kredensial_yang_benar(): void
    {
        $user = User::factory()->customer()->create([
            'email'    => 'pelanggan@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post(route('login.store'), [
            'email'    => 'pelanggan@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test login admin diarahkan ke admin dashboard.
     */
    public function test_admin_login_diarahkan_ke_dashboard_admin(): void
    {
        $admin = User::factory()->admin()->create([
            'email'    => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post(route('login.store'), [
            'email'    => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    /**
     * Test login gagal dengan password salah.
     */
    public function test_login_gagal_jika_password_salah(): void
    {
        $user = User::factory()->create([
            'email'    => 'user@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post(route('login.store'), [
            'email'    => 'user@example.com',
            'password' => 'passwordsalah',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test proses logout.
     */
    public function test_user_dapat_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    /**
     * Test proteksi role middleware: customer dilarang membuka admin dashboard (403).
     */
    public function test_customer_dilarang_mengakses_halaman_admin(): void
    {
        $customer = User::factory()->customer()->create();

        $response = $this->actingAs($customer)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    /**
     * Test admin dapat mengakses halaman admin dashboard (200).
     */
    public function test_admin_dapat_mengakses_halaman_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Ringkasan');
    }
}
