<?php

namespace App\Services;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use App\Models\SchoolApplication;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    /**
     * Membuat Snap Token untuk pesanan tiket umum.
     *
     * @param Order $order
     * @return string Snap Token
     * @throws Exception
     */
    public function createSnapTokenForOrder(Order $order): string
    {
        if ($order->status !== Order::STATUS_PENDING) {
            throw new Exception("Pesanan ini tidak dapat dibayar karena statusnya '{$order->status}'.");
        }

        // Generate ID transaksi unik untuk Midtrans: ORD-{order_id}-{timestamp}
        // Format unik ini mencegah duplikasi ID di Midtrans Sandbox
        $midtransOrderId = "ORD-{$order->id}-" . time();

        // Simpan order_id Midtrans ke kolom transaction_id pada tabel payments
        // agar status dapat disinkronkan secara langsung dari server ke API Midtrans
        $payment = Payment::where('order_id', $order->id)->first();
        if ($payment) {
            $payment->update(['transaction_id' => $midtransOrderId]);
        }

        $itemDetails = [];
        foreach ($order->orderDetails as $detail) {
            $itemDetails[] = [
                'id'       => (string) $detail->ticket_id,
                'price'    => (int) $detail->price,
                'quantity' => (int) $detail->quantity,
                'name'     => mb_substr($detail->ticket->name ?? 'Tiket', 0, 50),
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => (int) $order->total_price,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email'      => $order->user->email,
            ],
            'item_details' => $itemDetails,
        ];

        // Pastikan konfigurasi Midtrans sudah terpasang
        $this->ensureConfigured();

        return \Midtrans\Snap::getSnapToken($params);
    }

    /**
     * Membuat Snap Token untuk pembayaran paket sekolah.
     * Aturan Bisnis: DITOLAK/DIBLOKIR jika status pengajuan belum 'approved'!
     *
     * @param SchoolApplication $application
     * @return string Snap Token
     * @throws Exception
     */
    public function createSnapTokenForSchoolApplication(SchoolApplication $application): string
    {
        // Pengecekan Kritis: Pembayaran paket sekolah diblokir jika belum disetujui admin
        if ($application->status !== SchoolApplication::STATUS_APPROVED) {
            throw new Exception("Pembayaran paket sekolah ditolak karena pengajuan belum disetujui (Approved) oleh Administrator.");
        }

        $totalAmount = (int) ($application->payment->amount ?? $application->calculateTotal());
        $midtransOrderId = "SCH-{$application->id}-" . time();

        $payment = Payment::where('school_application_id', $application->id)->first();
        if ($payment) {
            $payment->update(['transaction_id' => $midtransOrderId]);
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => $totalAmount,
            ],
            'customer_details' => [
                'first_name' => $application->responsible_person,
                'email'      => $application->user->email,
            ],
            'item_details' => [
                [
                    'id'       => (string) $application->school_package_id,
                    'price'    => (int) $application->schoolPackage->price_per_person,
                    'quantity' => (int) $application->participant_count,
                    'name'     => mb_substr($application->schoolPackage->name, 0, 50),
                ]
            ],
        ];

        $this->ensureConfigured();

        return \Midtrans\Snap::getSnapToken($params);
    }

    /**
     * Verifikasi keaslian Signature Key yang dikirim oleh webhook Midtrans.
     * Rumus: SHA512(order_id + status_code + gross_amount + ServerKey)
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = config('midtrans.server_key');
        $computedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($computedSignature, $signatureKey);
    }

    /**
     * Menangani notifikasi webhook Midtrans secara Idempotent dan aman.
     *
     * @param array $payload Data notifikasi dari Midtrans
     * @return array Status proses ['success' => bool, 'message' => string]
     * @throws Exception
     */
    public function handleNotification(array $payload): array
    {
        $orderIdStr       = $payload['order_id'] ?? '';
        $statusCode       = $payload['status_code'] ?? '';
        $grossAmount      = $payload['gross_amount'] ?? '';
        $signatureKey     = $payload['signature_key'] ?? '';
        $transactionStatus= $payload['transaction_status'] ?? '';
        $fraudStatus      = $payload['fraud_status'] ?? 'accept';
        $paymentType      = $payload['payment_type'] ?? 'midtrans';
        $transactionId    = $payload['transaction_id'] ?? null;

        // 1. Verifikasi Signature Key untuk memastikan notifikasi berasal resmi dari Midtrans
        if (! $this->verifySignature($orderIdStr, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning("Midtrans Webhook: Signature Key tidak valid untuk order_id: {$orderIdStr}");
            throw new Exception("Signature key tidak valid.");
        }

        // 2. Parsing prefix (ORD atau SCH) dan ID entitas asli dari order_id string
        // Contoh: ORD-5-1711234567 -> ['ORD', '5', '1711234567']
        $parts = explode('-', $orderIdStr);
        $prefix = $parts[0] ?? '';
        $entityId = (int) ($parts[1] ?? 0);

        if (! in_array($prefix, ['ORD', 'SCH'], true) || $entityId <= 0) {
            throw new Exception("Format order_id Midtrans tidak dikenali: {$orderIdStr}");
        }

        // 3. Proses notifikasi di dalam transaksi database dengan locking
        return DB::transaction(function () use ($prefix, $entityId, $transactionStatus, $fraudStatus, $paymentType, $transactionId) {
            if ($prefix === 'ORD') {
                return $this->processOrderPayment($entityId, $transactionStatus, $fraudStatus, $paymentType, $transactionId);
            } else {
                return $this->processSchoolPayment($entityId, $transactionStatus, $fraudStatus, $paymentType, $transactionId);
            }
        });
    }

    /**
     * Memproses notifikasi untuk Pesanan Tiket Umum (ORD).
     */
    protected function processOrderPayment(int $orderId, string $status, string $fraud, string $paymentType, ?string $transactionId): array
    {
        // Kunci baris order untuk mencegah race condition (Idempotency)
        $order = Order::lockForUpdate()->find($orderId);
        if (! $order) {
            throw new Exception("Pesanan tiket dengan ID #{$orderId} tidak ditemukan.");
        }

        // ATURAN PENTING: Status yang sudah 'paid' tidak boleh diubah lagi
        if ($order->status === Order::STATUS_PAID) {
            return ['success' => true, 'message' => 'Pesanan sudah berstatus Paid (Idempotent: diabaikan).'];
        }

        $payment = Payment::where('order_id', $order->id)->first();

        // Pemetaan status Midtrans:
        // settlement/capture(accept) -> paid/success
        // pending -> pending
        // deny/cancel/failure -> cancelled/failed
        // expire -> expired
        if ($status === 'settlement' || ($status === 'capture' && $fraud === 'accept')) {
            $order->update(['status' => Order::STATUS_PAID]);

            if ($payment) {
                $payment->update([
                    'transaction_id' => $transactionId,
                    'payment_method' => $paymentType,
                    'payment_status' => Payment::STATUS_SUCCESS,
                    'paid_at'        => now(),
                ]);
            }

            // Terbitkan E-Ticket HANYA jika belum terbit (Idempotent)
            if (! ETicket::where('order_id', $order->id)->exists()) {
                ETicket::create([
                    'order_id'              => $order->id,
                    'school_application_id' => null,
                    'ticket_code'           => ETicket::generateCode(),
                    'issued_at'             => now(),
                    'status'                => ETicket::STATUS_ACTIVE,
                ]);
            }

            return ['success' => true, 'message' => 'Pembayaran pesanan tiket berhasil diverifikasi. E-Ticket telah diterbitkan.'];
        } elseif ($status === 'pending') {
            if ($payment) {
                $payment->update([
                    'transaction_id' => $transactionId,
                    'payment_method' => $paymentType,
                    'payment_status' => Payment::STATUS_PENDING,
                ]);
            }
            return ['success' => true, 'message' => 'Status pembayaran tercatat pending.'];
        } elseif (in_array($status, ['deny', 'cancel', 'failure'], true)) {
            $order->update(['status' => Order::STATUS_CANCELLED]);
            if ($payment) {
                $payment->update([
                    'transaction_id' => $transactionId,
                    'payment_method' => $paymentType,
                    'payment_status' => Payment::STATUS_FAILED,
                ]);
            }
            return ['success' => true, 'message' => 'Pembayaran ditolak atau dibatalkan.'];
        } elseif ($status === 'expire') {
            $order->update(['status' => Order::STATUS_EXPIRED]);
            if ($payment) {
                $payment->update([
                    'transaction_id' => $transactionId,
                    'payment_method' => $paymentType,
                    'payment_status' => Payment::STATUS_EXPIRED,
                ]);
            }
            return ['success' => true, 'message' => 'Batas waktu pembayaran pesanan telah kedaluwarsa.'];
        }

        return ['success' => true, 'message' => 'Notifikasi diproses: ' . $status];
    }

    /**
     * Memproses notifikasi untuk Pengajuan Paket Sekolah (SCH).
     */
    protected function processSchoolPayment(int $applicationId, string $status, string $fraud, string $paymentType, ?string $transactionId): array
    {
        $application = SchoolApplication::lockForUpdate()->find($applicationId);
        if (! $application) {
            throw new Exception("Pengajuan sekolah dengan ID #{$applicationId} tidak ditemukan.");
        }

        // Status yang sudah 'paid' tidak boleh diubah lagi
        if ($application->status === SchoolApplication::STATUS_PAID) {
            return ['success' => true, 'message' => 'Pengajuan sekolah sudah berstatus Paid (Idempotent: diabaikan).'];
        }

        $payment = Payment::where('school_application_id', $application->id)->first();

        if ($status === 'settlement' || ($status === 'capture' && $fraud === 'accept')) {
            $application->update(['status' => SchoolApplication::STATUS_PAID]);

            if ($payment) {
                $payment->update([
                    'transaction_id' => $transactionId,
                    'payment_method' => $paymentType,
                    'payment_status' => Payment::STATUS_SUCCESS,
                    'paid_at'        => now(),
                ]);
            }

            // Terbitkan E-Ticket rombongan sekolah (Idempotent)
            if (! ETicket::where('school_application_id', $application->id)->exists()) {
                ETicket::create([
                    'order_id'              => null,
                    'school_application_id' => $application->id,
                    'ticket_code'           => ETicket::generateCode(),
                    'issued_at'             => now(),
                    'status'                => ETicket::STATUS_ACTIVE,
                ]);
            }

            return ['success' => true, 'message' => 'Pembayaran paket sekolah berhasil diverifikasi. E-Ticket rombongan telah diterbitkan.'];
        } elseif ($status === 'pending') {
            if ($payment) {
                $payment->update([
                    'transaction_id' => $transactionId,
                    'payment_method' => $paymentType,
                    'payment_status' => Payment::STATUS_PENDING,
                ]);
            }
            return ['success' => true, 'message' => 'Pembayaran paket sekolah tercatat pending.'];
        } elseif (in_array($status, ['deny', 'cancel', 'failure'], true)) {
            if ($payment) {
                $payment->update([
                    'transaction_id' => $transactionId,
                    'payment_method' => $paymentType,
                    'payment_status' => Payment::STATUS_FAILED,
                ]);
            }
            return ['success' => true, 'message' => 'Pembayaran paket sekolah gagal/dibatalkan.'];
        } elseif ($status === 'expire') {
            if ($payment) {
                $payment->update([
                    'transaction_id' => $transactionId,
                    'payment_method' => $paymentType,
                    'payment_status' => Payment::STATUS_EXPIRED,
                ]);
            }
            return ['success' => true, 'message' => 'Batas waktu pembayaran paket sekolah kedaluwarsa.'];
        }

        return ['success' => true, 'message' => 'Notifikasi sekolah diproses: ' . $status];
    }

    /**
     * Sinkronisasi status transaksi langsung dari server Midtrans API.
     * Fitur ini memverifikasi status pembayaran secara server-to-server ke Midtrans,
     * sehingga status langsung ter-update di web lokal meskipun webhook belum/tidak sampai.
     *
     * @param string $midtransOrderId
     * @return array
     */
    public function syncTransactionStatus(string $midtransOrderId): array
    {
        $this->ensureConfigured();

        try {
            $statusObj = \Midtrans\Transaction::status($midtransOrderId);
            $payload = is_object($statusObj) ? (array) $statusObj : $statusObj;

            $parts = explode('-', $midtransOrderId);
            $prefix = $parts[0] ?? '';
            $entityId = (int) ($parts[1] ?? 0);

            if (! in_array($prefix, ['ORD', 'SCH'], true) || $entityId <= 0) {
                return ['success' => false, 'message' => "Format order_id tidak valid: {$midtransOrderId}"];
            }

            $transactionStatus = $payload['transaction_status'] ?? '';
            $fraudStatus       = $payload['fraud_status'] ?? 'accept';
            $paymentType       = $payload['payment_type'] ?? 'midtrans';
            $transactionId     = $payload['transaction_id'] ?? $midtransOrderId;

            return DB::transaction(function () use ($prefix, $entityId, $transactionStatus, $fraudStatus, $paymentType, $transactionId) {
                if ($prefix === 'ORD') {
                    return $this->processOrderPayment($entityId, $transactionStatus, $fraudStatus, $paymentType, $transactionId);
                } else {
                    return $this->processSchoolPayment($entityId, $transactionStatus, $fraudStatus, $paymentType, $transactionId);
                }
            });
        } catch (Exception $e) {
            Log::info("Midtrans sync status ({$midtransOrderId}): " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Memastikan konfigurasi SDK Midtrans aktif.
     */
    protected function ensureConfigured(): void
    {
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized  = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds        = config('midtrans.is_3ds');
    }
}
