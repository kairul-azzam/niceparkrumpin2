<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetail extends Model
{
    /**
     * Kolom yang boleh diisi massal.
     */
    protected $fillable = [
        'order_id',
        'ticket_id',
        'quantity',
        'price', // Snapshot harga saat pemesanan — penting! Harga bisa berubah di masa depan
    ];

    /**
     * Casting tipe data.
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'price'    => 'decimal:2',
        ];
    }

    // ==========================================
    // Relasi
    // ==========================================

    /**
     * Detail ini milik satu pesanan.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Detail ini mereferensikan satu tiket.
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * Hitung subtotal untuk baris detail ini (harga × jumlah).
     */
    public function getSubtotalAttribute(): float
    {
        return $this->price * $this->quantity;
    }
}
