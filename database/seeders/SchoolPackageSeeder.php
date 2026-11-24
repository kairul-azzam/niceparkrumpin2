<?php

namespace Database\Seeders;

use App\Models\SchoolPackage;
use Illuminate\Database\Seeder;

class SchoolPackageSeeder extends Seeder
{
    /**
     * Buat beberapa paket kunjungan sekolah sebagai data awal.
     */
    public function run(): void
    {
        $packages = [
            [
                'name'                      => 'Paket Edukasi Alam',
                'description'               => 'Paket kunjungan edukatif yang mengenalkan siswa pada keanekaragaman hayati dan lingkungan alam. Termasuk pemandu, sesi belajar, dan makan siang. Cocok untuk SD dan SMP.',
                'price_per_person'          => 55000,
                'original_price_per_person' => 70000, // Diskon promo 21%
                'minimum_participants'      => 30,
                'image'                     => null,
            ],
            [
                'name'                      => 'Paket Outbound Pelajar',
                'description'               => 'Paket outbound dengan berbagai aktivitas fisik dan permainan tim yang membangun kerjasama antar siswa. Termasuk instruktur berpengalaman, peralatan, dan snack. Cocok untuk SMP dan SMA.',
                'price_per_person'          => 85000,
                'original_price_per_person' => null,
                'minimum_participants'      => 40,
                'image'                     => null,
            ],
            [
                'name'                 => 'Paket Studi Lingkungan',
                'description'          => 'Paket studi lapangan untuk siswa yang ingin belajar langsung tentang ekosistem dan pelestarian lingkungan. Termasuk pemandu ahli, modul belajar, dan sertifikat partisipasi.',
                'price_per_person'     => 75000,
                'minimum_participants' => 25,
                'image'                => null,
            ],
            [
                'name'                 => 'Paket Mini Wisata Kelas',
                'description'          => 'Paket wisata santai untuk kelas kecil. Termasuk tur keliling taman, kunjungan ke area satwa, foto bersama, dan suvenir. Cocok untuk TK dan SD kelas awal.',
                'price_per_person'     => 55000,
                'minimum_participants' => 20,
                'image'                => null,
            ],
        ];

        foreach ($packages as $package) {
            SchoolPackage::create($package);
        }
    }
}
