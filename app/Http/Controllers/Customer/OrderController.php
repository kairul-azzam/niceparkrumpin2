<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreOrderRequest;
use App\Models\Order;
use App\Models\Ticket;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar riwayat pesanan tiket umum milik pengguna yang login.
     */
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Eager loading orderDetails.ticket dan payment untuk mencegah masalah N+1 Query
        $orders = $user->orders()
            ->with(['orderDetails.ticket', 'payment', 'eTicket'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    /**
     * Menampilkan formulir pemesanan tiket umum.
     */
    public function create(Request $request): View
    {
        // Ambil semua tiket yang stoknya masih tersedia
        $tickets = Ticket::where('stock', '>', 0)->get();

        // Tiket yang dipilih langsung dari halaman detail/katalog (opsional)
        $selectedTicketId = (int) $request->query('ticket_id');

        return view('customer.orders.create', compact('tickets', 'selectedTicketId'));
    }

    /**
     * Memproses penyimpanan pesanan tiket umum ke database.
     */
    public function store(StoreOrderRequest $request, OrderService $orderService): RedirectResponse
    {
        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();

            $order = $orderService->createOrder(
                user: $user,
                visitDate: $request->input('visit_date'),
                items: $request->input('items')
            );

            return redirect()->route('customer.orders.show', $order)
                ->with('success', 'Pesanan tiket Anda berhasil dibuat! Silakan lanjutkan pembayaran.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Menampilkan rincian pesanan tiket tertentu.
     * Dilindungi otorisasi Policy agar pelanggan tidak bisa melihat pesanan orang lain.
     */
    public function show(Order $order, \App\Services\MidtransService $midtransService): View
    {
        // Pemeriksaan kepemilikan data (Otorisasi Policy):
        // Jika bukan pemilik dan bukan admin, otomatis membalas 403 Forbidden
        Gate::authorize('view', $order);

        // Jika pesanan masih pending dan sudah pernah membuat sesi Midtrans,
        // cek status ke server Midtrans API secara otomatis (bermanfaat saat webhook lokal/ngrok belum sampai)
        if ($order->status === Order::STATUS_PENDING && $order->payment?->transaction_id) {
            $midtransService->syncTransactionStatus($order->payment->transaction_id);
            $order->refresh();
        }

        // Eager loading detail tiket, pembayaran, dan e-ticket
        $order->load(['orderDetails.ticket', 'payment', 'eTicket']);

        return view('customer.orders.show', compact('order'));
    }
}
