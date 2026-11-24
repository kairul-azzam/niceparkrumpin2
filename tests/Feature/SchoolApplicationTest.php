<?php

namespace Tests\Feature;

use App\Models\SchoolApplication;
use App\Models\SchoolPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolApplicationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer1;
    private User $customer2;
    private SchoolPackage $package;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();

        $this->customer1 = User::factory()->customer()->create([
            'name'  => 'Guru Budi',
            'email' => 'guru.budi@example.com',
        ]);

        $this->customer2 = User::factory()->customer()->create([
            'name'  => 'Guru Siti',
            'email' => 'guru.siti@example.com',
        ]);

        $this->package = SchoolPackage::factory()->create([
            'name'                 => 'Paket Edukasi Alam',
            'price_per_person'     => 60000,
            'minimum_participants' => 30,
        ]);
    }

    public function test_customer_dapat_melihat_halaman_formulir_pengajuan_sekolah(): void
    {
        $response = $this->actingAs($this->customer1)->get(route('customer.school-applications.create'));

        $response->assertStatus(200);
        $response->assertSee('Formulir Pengajuan Paket Sekolah');
        $response->assertSee('Paket Edukasi Alam');
    }

    public function test_customer_berhasil_mengirim_pengajuan_paket_sekolah(): void
    {
        $visitDate = now()->addDays(14)->format('Y-m-d');
        $participantCount = 40; // >= min 30

        $response = $this->actingAs($this->customer1)->post(route('customer.school-applications.store'), [
            'school_package_id'  => $this->package->id,
            'school_name'        => 'SMP Negeri 1 Rumpin',
            'responsible_person' => 'Budi Santoso, S.Pd.',
            'visit_date'         => $visitDate,
            'participant_count'  => $participantCount,
        ]);

        $application = SchoolApplication::where('user_id', $this->customer1->id)->latest()->first();
        $this->assertNotNull($application);
        $response->assertRedirect(route('customer.school-applications.show', $application));

        // 1. Verifikasi data pengajuan tersimpan dengan status 'pending'
        $this->assertEquals('pending', $application->status);
        $this->assertEquals('SMP Negeri 1 Rumpin', $application->school_name);
        $this->assertEquals(40, $application->participant_count);

        // 2. Verifikasi payments.amount dihitung dari participant_count x price_per_person
        // 40 x 60.000 = 2.400.000
        $this->assertDatabaseHas('payments', [
            'order_id'              => null,
            'school_application_id' => $application->id,
            'amount'                => 2400000,
            'payment_status'        => 'pending',
        ]);
    }

    public function test_pengajuan_gagal_jika_jumlah_peserta_kurang_dari_minimum_paket(): void
    {
        $response = $this->actingAs($this->customer1)->post(route('customer.school-applications.store'), [
            'school_package_id'  => $this->package->id,
            'school_name'        => 'SD Sukamaju',
            'responsible_person' => 'Guru Budi',
            'visit_date'         => now()->addDays(7)->format('Y-m-d'),
            'participant_count'  => 20, // Kurang dari minimum 30!
        ]);

        $response->assertSessionHasErrors('participant_count');
        $this->assertDatabaseCount('school_applications', 0);
    }

    public function test_pengajuan_gagal_jika_tanggal_kunjungan_di_masa_lalu(): void
    {
        $response = $this->actingAs($this->customer1)->post(route('customer.school-applications.store'), [
            'school_package_id'  => $this->package->id,
            'school_name'        => 'SD Sukamaju',
            'responsible_person' => 'Guru Budi',
            'visit_date'         => now()->subDays(1)->format('Y-m-d'), // Masa lalu
            'participant_count'  => 35,
        ]);

        $response->assertSessionHasErrors('visit_date');
        $this->assertDatabaseCount('school_applications', 0);
    }

    public function test_customer_dilarang_melihat_pengajuan_milik_customer_lain(): void
    {
        $applicationCust1 = SchoolApplication::factory()->create([
            'user_id'           => $this->customer1->id,
            'school_package_id' => $this->package->id,
        ]);

        $response = $this->actingAs($this->customer2)->get(route('customer.school-applications.show', $applicationCust1));

        $response->assertStatus(403);
    }

    public function test_admin_dapat_melihat_daftar_pengajuan_sekolah(): void
    {
        SchoolApplication::factory()->count(2)->create([
            'school_package_id' => $this->package->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.school-applications.index'));

        $response->assertStatus(200);
        $response->assertSee('Pengajuan Kunjungan Sekolah');
    }

    public function test_admin_dapat_menyetujui_pengajuan_sekolah(): void
    {
        $application = SchoolApplication::factory()->create([
            'user_id'           => $this->customer1->id,
            'school_package_id' => $this->package->id,
            'status'            => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.school-applications.approve', $application));

        $response->assertRedirect(route('admin.school-applications.show', $application));
        $this->assertEquals('approved', $application->fresh()->status);
    }

    public function test_admin_dapat_menolak_pengajuan_sekolah_dengan_alasan_wajib(): void
    {
        $application = SchoolApplication::factory()->create([
            'user_id'           => $this->customer1->id,
            'school_package_id' => $this->package->id,
            'status'            => 'pending',
        ]);

        $reason = 'Mohon maaf, kuota instuktur edukasi pada tanggal tersebut sudah penuh terisi.';

        $response = $this->actingAs($this->admin)->patch(route('admin.school-applications.reject', $application), [
            'rejection_reason' => $reason,
        ]);

        $response->assertRedirect(route('admin.school-applications.show', $application));

        $fresh = $application->fresh();
        $this->assertEquals('rejected', $fresh->status);
        $this->assertEquals($reason, $fresh->rejection_reason);
    }

    public function test_penolakan_gagal_jika_alasan_kosong(): void
    {
        $application = SchoolApplication::factory()->create([
            'user_id'           => $this->customer1->id,
            'school_package_id' => $this->package->id,
            'status'            => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.school-applications.reject', $application), [
            'rejection_reason' => '', // Kosong!
        ]);

        $response->assertSessionHasErrors('rejection_reason');
        $this->assertEquals('pending', $application->fresh()->status);
    }

    public function test_customer_dilarang_menyetujui_atau_menolak_pengajuan(): void
    {
        $application = SchoolApplication::factory()->create([
            'school_package_id' => $this->package->id,
            'status'            => 'pending',
        ]);

        // Customer mencoba hit route approve admin
        $this->actingAs($this->customer1)
            ->patch(route('admin.school-applications.approve', $application))
            ->assertStatus(403);

        // Customer mencoba hit route reject admin
        $this->actingAs($this->customer1)
            ->patch(route('admin.school-applications.reject', $application), [
                'rejection_reason' => 'Hack Reason',
            ])
            ->assertStatus(403);
    }
}
