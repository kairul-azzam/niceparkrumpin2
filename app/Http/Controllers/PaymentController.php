<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SchoolApplication;
use App\Services\MidtransService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Mengambil Snap Token untuk pembayaran pesanan tiket umum.
     */
    public function getSnapTokenOrder(Order $order, MidtransService $midtransService): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Pemeriksaan kepemilikan data
        if ($user->id !== $order->user_id && ! $user->isAdmin()) {
            return response()->json([
                'error' => 'Akses ditolak: Anda tidak memiliki izin untuk membayar pesanan ini.'
            ], 403);
        }

        try {
            $snapToken = $midtransService->createSnapTokenForOrder($order);

            return response()->json([
                'snap_token' => $snapToken,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Mengambil Snap Token untuk pembayaran paket kunjungan sekolah.
     * Aturan Kritis: Pembayaran DITOLAK jika pengajuan belum berstatus 'approved'.
     */
    public function getSnapTokenSchoolApplication(SchoolApplication $schoolApplication, MidtransService $midtransService): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->id !== $schoolApplication->user_id && ! $user->isAdmin()) {
            return response()->json([
                'error' => 'Akses ditolak: Anda tidak memiliki izin untuk membayar pengajuan ini.'
            ], 403);
        }

        // Pengecekan aturan bisnis: wajib approved sebelum bayar
        if ($schoolApplication->status !== SchoolApplication::STATUS_APPROVED) {
            return response()->json([
                'error' => 'Pembayaran ditolak: Pengajuan sekolah belum disetujui (Approved) oleh Administrator.'
            ], 403);
        }

        try {
            $snapToken = $midtransService->createSnapTokenForSchoolApplication($schoolApplication);

            return response()->json([
                'snap_token' => $snapToken,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Endpoint Webhook Notifikasi Pembayaran dari Server Midtrans.
     * Dipanggil langsung oleh Midtrans saat terjadi perubahan status transaksi.
     */
    public function notification(Request $request, MidtransService $midtransService): JsonResponse
    {
        try {
            $payload = $request->all();

            Log::info('Midtrans Webhook Received:', $payload);

            $result = $midtransService->handleNotification($payload);

            return response()->json($result, 200);
        } catch (Exception $e) {
            Log::error('Midtrans Webhook Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 403);
        }
    }

    /**
     * Meminta server memverifikasi status transaksi langsung ke Midtrans API.
     * Dipanggil secara asinkron (AJAX) setelah pop-up Snap selesai, atau saat reload.
     */
    public function syncOrderPayment(Request $request, Order $order, MidtransService $midtransService): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->id !== $order->user_id && ! $user->isAdmin()) {
            return response()->json(['error' => 'Akses ditolak.'], 403);
        }

        $midtransOrderId = $request->input('order_id') ?: $order->payment?->transaction_id;

        if (! $midtransOrderId) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada ID transaksi Midtrans yang tercatat.',
            ], 400);
        }

        $result = $midtransService->syncTransactionStatus($midtransOrderId);

        $order->refresh();

        return response()->json([
            'success' => $result['success'] ?? false,
            'message' => $result['message'] ?? '',
            'status'  => $order->status,
        ]);
    }

    /**
     * Sinkronisasi status pengajuan sekolah langsung ke Midtrans API.
     */
    public function syncSchoolApplicationPayment(Request $request, SchoolApplication $schoolApplication, MidtransService $midtransService): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->id !== $schoolApplication->user_id && ! $user->isAdmin()) {
            return response()->json(['error' => 'Akses ditolak.'], 403);
        }

        $midtransOrderId = $request->input('order_id') ?: $schoolApplication->payment?->transaction_id;

        if (! $midtransOrderId) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada ID transaksi Midtrans yang tercatat.',
            ], 400);
        }

        $result = $midtransService->syncTransactionStatus($midtransOrderId);

        $schoolApplication->refresh();

        return response()->json([
            'success' => $result['success'] ?? false,
            'message' => $result['message'] ?? '',
            'status'  => $schoolApplication->status,
        ]);
    }
}
