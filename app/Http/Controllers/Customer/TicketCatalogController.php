<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\View\View;

class TicketCatalogController extends Controller
{
    /**
     * Menampilkan katalog semua tiket umum yang tersedia.
     */
    public function index(): View
    {
        // Ambil tiket yang stoknya masih tersedia lebih diutamakan, paginasi 9 per halaman
        $tickets = Ticket::orderByRaw('stock > 0 DESC')
            ->latest()
            ->paginate(9);

        return view('customer.tickets.index', compact('tickets'));
    }

    /**
     * Menampilkan detail satu tiket umum beserta ketentuan pemesanan.
     */
    public function show(Ticket $ticket): View
    {
        // Rekomendasi tiket lainnya untuk cross-selling
        $otherTickets = Ticket::where('id', '!=', $ticket->id)
            ->where('stock', '>', 0)
            ->limit(3)
            ->get();

        return view('customer.tickets.show', compact('ticket', 'otherTickets'));
    }
}
