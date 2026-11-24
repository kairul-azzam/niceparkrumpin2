<?php

namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Buat beberapa tiket umum sebagai data awal.
     */
    public function run(): void
    {
        $tickets = [
            [
                'name'        => 'Tiket Dewasa',
                'description' => 'Tiket masuk untuk pengunjung dewasa (usia 13 tahun ke atas). Sudah termasuk akses ke semua wahana utama dan area taman.',
                'price'       => 50000,
                'stock'       => 500,
                'image'       => null,
            ],
            [
                'name'        => 'Tiket Anak-anak',
                'description' => 'Tiket masuk untuk anak-anak usia 3–12 tahun. Sudah termasuk akses ke wahana khusus anak dan area bermain.',
                'price'       => 35000,
                'stock'       => 300,
                'image'       => null,
            ],
            [
                'name'        => 'Tiket Lansia',
                'description' => 'Tiket masuk dengan harga spesial untuk pengunjung berusia 60 tahun ke atas. Termasuk akses ke semua fasilitas.',
                'price'       => 30000,
                'stock'       => 200,
                'image'       => null,
            ],
            [
                'name'        => 'Tiket Pelajar',
                'description' => 'Tiket masuk dengan diskon untuk pelajar aktif. Tunjukkan kartu pelajar/KTM saat masuk.',
                'price'       => 40000,
                'stock'       => 400,
                'image'       => null,
            ],
        ];

        foreach ($tickets as $ticket) {
            Ticket::create($ticket);
        }
    }
}
