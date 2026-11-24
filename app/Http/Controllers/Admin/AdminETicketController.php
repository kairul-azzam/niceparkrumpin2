<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminETicketController extends Controller
{
    /**
     * Menampilkan daftar semua E-Ticket yang sudah terbit di sistem.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $eTicketsQuery = ETicket::with([
            'order.user',
            'order.orderDetails.ticket',
            'schoolApplication.user',
            'schoolApplication.schoolPackage'
        ])->latest('issued_at');

        if ($status && in_array($status, ['active', 'used', 'cancelled'], true)) {
            $eTicketsQuery->where('status', $status);
        }

        $eTickets = $eTicketsQuery->paginate(15)->withQueryString();

        return view('admin.e-tickets.index', compact('eTickets', 'status'));
    }

    /**
     * Mengubah status E-Ticket (misal: memvalidasi tiket masuk menjadi 'used' di loket pintu).
     */
    public function updateStatus(Request $request, ETicket $eTicket): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:active,used,cancelled'],
        ]);

        $eTicket->update(['status' => $request->input('status')]);

        return back()->with('success', "Status E-Ticket {$eTicket->ticket_code} berhasil diperbarui menjadi '{$eTicket->status}'.");
    }
}
