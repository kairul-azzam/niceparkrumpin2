<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Membuat pesanan tiket umum baru dengan transaksi database aman.
     *
     * @param User $user Pelanggan yang memesan
     * @param string $visitDate Tanggal kunjungan
     * @param array $items Array berformat [['ticket_id' => int, 'quantity' => int], ...]
     * @return Order
     * @throws Exception
     */
    public function createOrder(User $user, string $visitDate, array $items): Order
    {
        return DB::transaction(function () use ($user, $visitDate, $items) {
            $totalPrice = 0;
            $validItems = [];

            // 1. Validasi stok dengan lockForUpdate untuk mencegah race condition / stok minus
            foreach ($items as $item) {
                $qty = (int) ($item['quantity'] ?? 0);
                if ($qty <= 0) {
                    continue;
                }

                // Kunci baris tiket selama transaksi berlangsung
                $ticket = Ticket::lockForUpdate()->find($item['ticket_id']);

                if (! $ticket) {
                    throw new Exception("Tiket tidak ditemukan.");
                }

                if ($ticket->stock < $qty) {
                    throw new Exception("Stok tiket '{$ticket->name}' tidak mencukupi (tersisa {$ticket->stock} tiket).");
                }

                // Hitung subtotal di SERVER murni dari harga database (bukan dari input browser)
                $itemSubtotal = $ticket->price * $qty;
                $totalPrice += $itemSubtotal;

                $validItems[] = [
                    'ticket'   => $ticket,
                    'quantity' => $qty,
                    'price'    => $ticket->price, // Snapshot harga tiket saat ini
                ];
            }

            if (empty($validItems)) {
                throw new Exception("Tidak ada tiket yang dipesan.");
            }

            // 2. Simpan record pesanan ke tabel orders
            $order = Order::create([
                'user_id'     => $user->id,
                'visit_date'  => $visitDate,
                'total_price' => $totalPrice,
                'status'      => Order::STATUS_PENDING,
            ]);

            // 3. Simpan detail tiket dan kurangi stok secara aman
            foreach ($validItems as $valid) {
                OrderDetail::create([
                    'order_id'  => $order->id,
                    'ticket_id' => $valid['ticket']->id,
                    'quantity'  => $valid['quantity'],
                    'price'     => $valid['price'],
                ]);

                // Kurangi stok tiket
                $valid['ticket']->decrement('stock', $valid['quantity']);
            }

            // 4. Buat entri pembayaran awal (pending) di tabel payments
            // Tepat SATU dari order_id atau school_application_id yang terisi
            Payment::create([
                'order_id'              => $order->id,
                'school_application_id' => null,
                'transaction_id'        => null, // Diisi setelah ada transaksi Midtrans
                'payment_method'        => null,
                'amount'                => $totalPrice,
                'payment_status'        => Payment::STATUS_PENDING,
                'paid_at'               => null,
            ]);

            return $order;
        });
    }
}
