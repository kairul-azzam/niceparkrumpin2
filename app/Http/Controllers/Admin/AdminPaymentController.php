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

        // Eager load order.user dan schoolApplication.user untuk efisiensi
        $paymentsQuery = Payment::with([
            'order.user',
            'schoolApplication.user',
            'schoolApplication.schoolPackage'
        ])->latest();

        if ($status && in_array($status, ['pending', 'success', 'failed', 'expired'], true)) {
            $paymentsQuery->where('payment_status', $status);
        }

        $payments = $paymentsQuery->paginate(15)->withQueryString();

        return view('admin.payments.index', compact('payments', 'status'));
    }
}
