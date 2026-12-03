<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPaymentController extends Controller
{
    /**
     * Memantau seluruh status pembayaran transaksi tiket umum maupun paket sekolah.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('search', ''));
        $perPage = $this->resolvePerPage($request, 10);

        // Eager load order.user dan schoolApplication.user untuk efisiensi
        $paymentsQuery = Payment::with([
            'order.user',
            'schoolApplication.user',
            'schoolApplication.schoolPackage'
        ])->latest();

        if ($status && in_array($status, ['pending', 'success', 'failed', 'expired'], true)) {
            $paymentsQuery->where('payment_status', $status);
        }

        if ($search !== '') {
            $paymentsQuery->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhere('payment_method', 'like', "%{$search}%")
                  ->orWhereHas('order.user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('schoolApplication', function ($sq) use ($search) {
                      $sq->where('school_name', 'like', "%{$search}%")
                         ->orWhereHas('user', function ($uq) use ($search) {
                             $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                         });
                  });
            });
        }

        $payments = $paymentsQuery->paginate($perPage)->withQueryString();

        return view('admin.payments.index', compact('payments', 'status', 'search', 'perPage'));
    }
}
