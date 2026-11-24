<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    /**
     * Kolom yang boleh diisi massal.
     */
    protected $fillable = [
        'user_id',
        'visit_date',
        'total_price',
        'status',
    ];

    /**
     * Casting tipe data.
     */
    protected function casts(): array
    {
        return [
            'visit_date'  => 'date',
            'total_price' => 'decimal:2',
        ];
    }

    // ==========================================
    // Status Constants — agar tidak typo di kode
    // ==========================================

    const STATUS_PENDING   = 'pending';
    const STATUS_PAID      = 'paid';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_EXPIRED   = 'expired';

    // ==========================================
    // Relasi
    // ==========================================

    /**
     * Pesanan ini milik satu user (pelanggan).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Satu pesanan bisa punya banyak detail tiket.
     */
    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    /**
     * Satu pesanan punya satu catatan pembayaran.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Satu pesanan punya satu e-ticket (setelah pembayaran berhasil).
     */
    public function eTicket(): HasOne
    {
        return $this->hasOne(ETicket::class);
    }

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * Cek apakah pesanan bisa dibayar (statusnya masih pending).
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Cek apakah pesanan sudah lunas.
     */
    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }
}
