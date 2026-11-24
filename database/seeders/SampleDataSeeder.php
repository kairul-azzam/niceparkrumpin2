<?php

namespace Database\Seeders;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\SchoolApplication;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Buat data contoh: beberapa pesanan dan pengajuan sekolah
     * untuk menampilkan tampilan halaman yang lebih realistis saat demo.
     */
    public function run(): void
    {
        // Ambil user yang sudah ada dari UserSeeder
        $budi = User::where('email', 'budi@example.com')->first();
        $siti = User::where('email', 'siti@example.com')->first();

        // Ambil tiket yang sudah ada
        $tiketDewasa = Ticket::where('name', 'Tiket Dewasa')->first();
        $tiketAnak   = Ticket::where('name', 'Tiket Anak-anak')->first();

        // Ambil paket sekolah yang sudah ada
        $paketEdukasi  = \App\Models\SchoolPackage::where('name', 'Paket Edukasi Alam')->first();
        $paketOutbound = \App\Models\SchoolPackage::where('name', 'Paket Outbound Pelajar')->first();

        // ==========================================
        // CONTOH 1: Pesanan Budi — sudah PAID + e-ticket terbit
        // ==========================================
        $order1 = Order::create([
            'user_id'     => $budi->id,
            'visit_date'  => now()->addDays(7)->format('Y-m-d'),
            'total_price' => (2 * 50000) + (1 * 35000), // 2 dewasa + 1 anak
            'status'      => 'paid',
        ]);

        OrderDetail::create(['order_id' => $order1->id, 'ticket_id' => $tiketDewasa->id, 'quantity' => 2, 'price' => 50000]);
        OrderDetail::create(['order_id' => $order1->id, 'ticket_id' => $tiketAnak->id,   'quantity' => 1, 'price' => 35000]);

        $payment1 = Payment::create([
            'order_id'       => $order1->id,
            'transaction_id' => 'TRX-SAMPLE-001',
            'payment_method' => 'bank_transfer',
            'amount'         => $order1->total_price,
            'payment_status' => 'success',
            'paid_at'        => now()->subDays(1),
        ]);

        ETicket::create([
            'order_id'    => $order1->id,
            'ticket_code' => 'NPR-SAMPLE001A',
            'issued_at'   => now()->subDays(1),
            'status'      => 'active',
        ]);

        // ==========================================
        // CONTOH 2: Pesanan Siti — masih PENDING
        // ==========================================
        $order2 = Order::create([
            'user_id'     => $siti->id,
            'visit_date'  => now()->addDays(14)->format('Y-m-d'),
            'total_price' => 3 * 50000,
            'status'      => 'pending',
        ]);

        OrderDetail::create(['order_id' => $order2->id, 'ticket_id' => $tiketDewasa->id, 'quantity' => 3, 'price' => 50000]);

        Payment::create([
            'order_id'       => $order2->id,
            'transaction_id' => null,
            'payment_method' => null,
            'amount'         => $order2->total_price,
            'payment_status' => 'pending',
            'paid_at'        => null,
        ]);

        // ==========================================
        // CONTOH 3: Pengajuan Sekolah Budi — APPROVED, siap bayar
        // ==========================================
        $app1 = SchoolApplication::create([
            'user_id'            => $budi->id,
            'school_package_id'  => $paketEdukasi->id,
            'school_name'        => 'SMP Negeri 1 Rumpin',
            'responsible_person' => 'Pak Ahmad, S.Pd.',
            'visit_date'         => now()->addDays(21)->format('Y-m-d'),
            'participant_count'  => 45,
            'status'             => 'approved',
            'rejection_reason'   => null,
        ]);

        Payment::create([
            'school_application_id' => $app1->id,
            'transaction_id'        => null,
            'payment_method'        => null,
            'amount'                => 45 * $paketEdukasi->price_per_person,
            'payment_status'        => 'pending',
            'paid_at'               => null,
        ]);

        // ==========================================
        // CONTOH 4: Pengajuan Sekolah Siti — PENDING (menunggu admin)
        // ==========================================
        SchoolApplication::create([
            'user_id'            => $siti->id,
            'school_package_id'  => $paketOutbound->id,
            'school_name'        => 'SMA Negeri 2 Bogor',
            'responsible_person' => 'Bu Dewi, S.Pd.',
            'visit_date'         => now()->addDays(30)->format('Y-m-d'),
            'participant_count'  => 60,
            'status'             => 'pending',
            'rejection_reason'   => null,
        ]);

        // ==========================================
        // CONTOH 5: Pengajuan Sekolah — REJECTED (contoh penolakan)
        // ==========================================
        SchoolApplication::create([
            'user_id'            => $budi->id,
            'school_package_id'  => $paketOutbound->id,
            'school_name'        => 'MI Al-Hidayah',
            'responsible_person' => 'Pak Hasan',
            'visit_date'         => now()->subDays(5)->format('Y-m-d'), // tanggal lama (untuk contoh)
            'participant_count'  => 25, // kurang dari minimum 40 (contoh alasan tolak)
            'status'             => 'rejected',
            'rejection_reason'   => 'Jumlah peserta (25 orang) kurang dari minimum peserta paket Outbound (40 orang). Silakan pilih paket lain atau tambah peserta.',
        ]);
    }
}
