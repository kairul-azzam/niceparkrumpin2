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

        // Eager loading user, orderDetails.ticket, payment, dan eTicket untuk mencegah N+1 Query
        $ordersQuery = Order::with(['user', 'orderDetails.ticket', 'payment', 'eTicket'])
            ->latest();

        if ($status && in_array($status, ['pending', 'paid', 'cancelled', 'expired'], true)) {
            $ordersQuery->where('status', $status);
        }

        $orders = $ordersQuery->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders', 'status'));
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
