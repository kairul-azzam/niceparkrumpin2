<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    /**
     * Menampilkan daftar seluruh pesanan tiket umum dari semua pelanggan.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('search', ''));
        $perPage = $this->resolvePerPage($request, 10);

        // Eager loading user, orderDetails.ticket, payment, dan eTicket untuk mencegah N+1 Query
        $ordersQuery = Order::with(['user', 'orderDetails.ticket', 'payment', 'eTicket'])
            ->latest();

        if ($status && in_array($status, ['pending', 'paid', 'cancelled', 'expired'], true)) {
            $ordersQuery->where('status', $status);
        }

        if ($search !== '') {
            $numericId = preg_replace('/\D+/', '', $search);
            $ordersQuery->where(function ($q) use ($search, $numericId) {
                if ($numericId !== '') {
                    $q->orWhere('id', (int) $numericId);
                }
                $q->orWhereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('orderDetails.ticket', function ($tq) use ($search) {
                    $tq->where('name', 'like', "%{$search}%");
                })->orWhereHas('eTicket', function ($eq) use ($search) {
                    $eq->where('ticket_code', 'like', "%{$search}%");
                });
            });
        }

        $orders = $ordersQuery->paginate($perPage)->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'search', 'perPage'));
    }

    /**
     * Menampilkan detail pesanan pelanggan dari sudut pandang Admin.
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'orderDetails.ticket', 'payment', 'eTicket']);

        return view('admin.orders.show', compact('order'));
    }
}
