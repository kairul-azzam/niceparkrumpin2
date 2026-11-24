<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ETicket extends Model
{
    /**
     * Nama tabel di database.
     * Laravel secara default akan mencari "e_tickets" dari nama class "ETicket"
     * tapi kita tetapkan eksplisit agar tidak ambigu.
     */
    protected $table = 'e_tickets';

    /**
     * Kolom yang boleh diisi massal.
     */
    protected $fillable = [
        'order_id',
        'school_application_id',
        'ticket_code',
        'issued_at',
        'status',
    ];

    /**
     * Casting tipe data.
     */
    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
        ];
    }

    // ==========================================
    // Status Constants
    // ==========================================

    const STATUS_ACTIVE    = 'active';
    const STATUS_USED      = 'used';
    const STATUS_CANCELLED = 'cancelled';

    // ==========================================
    // Relasi
    // ==========================================

    /**
     * E-ticket bisa milik satu order (nullable).
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * E-ticket bisa milik satu pengajuan sekolah (nullable).
     */
    public function schoolApplication(): BelongsTo
    {
        return $this->belongsTo(SchoolApplication::class);
    }

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * Generate kode tiket unik.
     * Format: NPR-{UPPERCASE RANDOM 10 KARAKTER}
     * Contoh: NPR-AB3FX7KL2M
     */
    public static function generateCode(): string
    {
        do {
            $code = 'NPR-' . strtoupper(Str::random(10));
        } while (self::where('ticket_code', $code)->exists()); // Pastikan unik

        return $code;
    }

    /**
     * Apakah e-ticket masih aktif?
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Ambil pemilik e-ticket (dari order atau school_application).
     */
    public function getOwnerAttribute(): Order|SchoolApplication|null
    {
        return $this->order ?? $this->schoolApplication;
    }
}
