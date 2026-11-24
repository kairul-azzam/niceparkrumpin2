<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\SchoolApplication;
use App\Models\SchoolPackage;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class SchoolApplicationService
{
    /**
     * Menyimpan data pengajuan paket sekolah baru oleh pelanggan.
     *
     * @param User $user Pelanggan yang mengajukan
     * @param array $data Data tervalidasi dari form pengajuan
     * @return SchoolApplication
     * @throws Exception
     */
    public function createApplication(User $user, array $data): SchoolApplication
    {
        return DB::transaction(function () use ($user, $data) {
            $package = SchoolPackage::findOrFail($data['school_package_id']);

            // 1. Simpan data pengajuan sekolah berstatus 'pending'
            $application = SchoolApplication::create([
                'user_id'            => $user->id,
                'school_package_id'  => $package->id,
                'school_name'        => $data['school_name'],
                'responsible_person' => $data['responsible_person'],
                'visit_date'         => $data['visit_date'],
                'participant_count'  => (int) $data['participant_count'],
                'status'             => SchoolApplication::STATUS_PENDING,
                'rejection_reason'   => null,
            ]);

            // 2. Hitung total tagihan: participant_count × price_per_person
            // Karena tabel school_applications tidak memiliki kolom total harga,
            // total tagihan disimpan pada kolom payments.amount sesuai spesifikasi.
            $totalAmount = $application->participant_count * $package->price_per_person;

            // 3. Buat catatan pembayaran awal berstatus pending
            // Tepat SATU dari order_id atau school_application_id yang terisi
            Payment::create([
                'order_id'              => null,
                'school_application_id' => $application->id,
                'transaction_id'        => null,
                'payment_method'        => null,
                'amount'                => $totalAmount,
                'payment_status'        => Payment::STATUS_PENDING,
                'paid_at'               => null,
            ]);

            return $application;
        });
    }

    /**
     * Menyetujui pengajuan sekolah oleh Administrator.
     * Pengajuan hanya bisa disetujui jika masih berstatus 'pending'.
     *
     * @param SchoolApplication $application
     * @return SchoolApplication
     * @throws Exception
     */
    public function approve(SchoolApplication $application): SchoolApplication
    {
        if ($application->status !== SchoolApplication::STATUS_PENDING) {
            throw new Exception("Pengajuan ini tidak dapat disetujui karena statusnya saat ini adalah '{$application->status}'.");
        }

        $application->update([
            'status'           => SchoolApplication::STATUS_APPROVED,
            'rejection_reason' => null,
        ]);

        return $application;
    }

    /**
     * Menolak pengajuan sekolah oleh Administrator beserta alasan penolakan.
     * Pengajuan hanya bisa ditolak jika masih berstatus 'pending'.
     *
     * @param SchoolApplication $application
     * @param string $reason Alasan penolakan dari admin
     * @return SchoolApplication
     * @throws Exception
     */
    public function reject(SchoolApplication $application, string $reason): SchoolApplication
    {
        if ($application->status !== SchoolApplication::STATUS_PENDING) {
            throw new Exception("Pengajuan ini tidak dapat ditolak karena statusnya saat ini adalah '{$application->status}'.");
        }

        DB::transaction(function () use ($application, $reason) {
            $application->update([
                'status'           => SchoolApplication::STATUS_REJECTED,
                'rejection_reason' => $reason,
            ]);

            // Ubah status pembayaran menjadi gagal / failed
            if ($application->payment) {
                $application->payment->update([
                    'payment_status' => Payment::STATUS_FAILED,
                ]);
            }
        });

        return $application;
    }
}
