<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use App\Models\SchoolApplication;
use App\Models\Ticket;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan dashboard ringkasan statistik dan transaksi terkini bagi Administrator.
     */
    public function index(): View
    {
        // 1. Metrik Keuangan & Penjualan (Hanya pembayaran sukses)
        $totalRevenue = Payment::where('payment_status', Payment::STATUS_SUCCESS)->sum('amount');

        // 2. Metrik Pesanan Tiket Umum
        $totalOrders   = Order::count();
        $paidOrders    = Order::where('status', Order::STATUS_PAID)->count();
        $pendingOrders = Order::where('status', Order::STATUS_PENDING)->count();

        // 3. Metrik Pengajuan Paket Sekolah
        $totalSchoolApps   = SchoolApplication::count();
        $pendingSchoolApps = SchoolApplication::where('status', SchoolApplication::STATUS_PENDING)->count();
        $approvedSchoolApps= SchoolApplication::where('status', SchoolApplication::STATUS_APPROVED)->count();

        // 4. Metrik E-Ticket
        $totalETickets = ETicket::count();
        $activeETickets= ETicket::where('status', ETicket::STATUS_ACTIVE)->count();

        // 5. Transaksi Terbaru (Eager loading untuk efisiensi)
        $recentOrders = Order::with(['user', 'orderDetails.ticket'])
            ->latest()
            ->limit(5)
            ->get();

        $recentSchoolApps = SchoolApplication::with(['user', 'schoolPackage'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'paidOrders',
            'pendingOrders',
            'totalSchoolApps',
            'pendingSchoolApps',
            'approvedSchoolApps',
            'totalETickets',
            'activeETickets',
            'recentOrders',
            'recentSchoolApps'
        ));
    }
}
