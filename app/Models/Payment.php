<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    /**
     * Kolom yang boleh diisi massal.
     */
    protected $fillable = [
        'order_id',
        'school_application_id',
        'transaction_id',
        'payment_method',
        'amount',
        'payment_status',
        'paid_at',
    ];

    /**
     * Casting tipe data.
     */
    protected function casts(): array
    {
        return [
            'amount'  => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    // ==========================================
    // Status Constants
    // ==========================================

    const STATUS_PENDING = 'pending';
    const STATUS_SUCCESS = 'success';
    const STATUS_FAILED  = 'failed';
    const STATUS_EXPIRED = 'expired';

    // ==========================================
    // Relasi
    // ==========================================

    /**
     * Payment bisa milik satu order (nullable).
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Payment bisa milik satu pengajuan sekolah (nullable).
     */
    public function schoolApplication(): BelongsTo
    {
        return $this->belongsTo(SchoolApplication::class);
    }

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * Apakah pembayaran sudah berhasil?
     */
    public function isSuccess(): bool
    {
        return $this->payment_status === self::STATUS_SUCCESS;
    }

    /**
     * Ambil pemilik transaksi (order atau school_application).
     * Berguna untuk menampilkan info pemilik di halaman admin.
     */
    public function getOwnerAttribute(): Order|SchoolApplication|null
    {
        return $this->order ?? $this->schoolApplication;
    }
}
