<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan semua seeder secara berurutan.
     * Urutan PENTING karena ada foreign key constraint:
     * users → tickets + packages → orders → order_details + school_applications → payments → e_tickets
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,           // 1. Buat admin dan customer terlebih dahulu
            TicketSeeder::class,         // 2. Buat tiket umum
            SchoolPackageSeeder::class,  // 3. Buat paket sekolah
            SampleDataSeeder::class,     // 4. Buat data contoh (pesanan, pengajuan, pembayaran, e-ticket)
        ]);
    }
}
