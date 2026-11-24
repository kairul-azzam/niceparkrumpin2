<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomerETicketController extends Controller
{
    /**
     * Menampilkan daftar semua E-Ticket yang dimiliki oleh customer yang login.
     */
    public function index(): View
    {
        $userId = Auth::id();

        // Mengambil E-Ticket yang berasal dari Order Tiket Umum ATAU Pengajuan Sekolah milik customer
        // Eager loading relasi terkait untuk mencegah N+1 Query
        $eTickets = ETicket::where(function ($query) use ($userId) {
            $query->whereHas('order', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })->orWhereHas('schoolApplication', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            });
        })
        ->with([
            'order.orderDetails.ticket',
            'order.user',
            'schoolApplication.schoolPackage',
            'schoolApplication.user'
        ])
        ->latest('issued_at')
        ->paginate(10);

        return view('customer.e-tickets.index', compact('eTickets'));
    }

    /**
     * Menampilkan detail satu E-Ticket resmi.
     */
    public function show(ETicket $eTicket): View
    {
        // Pemeriksaan kepemilikan data melalui Policy
        Gate::authorize('view', $eTicket);

        $eTicket->load([
            'order.orderDetails.ticket',
            'order.user',
            'schoolApplication.schoolPackage',
            'schoolApplication.user'
        ]);

        return view('customer.e-tickets.show', compact('eTicket'));
    }

    /**
     * Tampilan cetak E-Ticket ramah printer (Print View).
     */
    public function print(ETicket $eTicket): View
    {
        Gate::authorize('view', $eTicket);

        $eTicket->load([
            'order.orderDetails.ticket',
            'order.user',
            'schoolApplication.schoolPackage',
            'schoolApplication.user'
        ]);

        return view('customer.e-tickets.print', compact('eTicket'));
    }
}
