<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SchoolApplication extends Model
{
    /** @use HasFactory<\Database\Factories\SchoolApplicationFactory> */
    use HasFactory;

    /**
     * Kolom yang boleh diisi massal.
     */
    protected $fillable = [
        'user_id',
        'school_package_id',
        'school_name',
        'responsible_person',
        'visit_date',
        'participant_count',
        'status',
        'rejection_reason',
    ];

    /**
     * Casting tipe data.
     */
    protected function casts(): array
    {
        return [
            'visit_date'        => 'date',
            'participant_count' => 'integer',
        ];
    }

    // ==========================================
    // Status Constants
    // ==========================================

    const STATUS_PENDING  = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_PAID     = 'paid';

    // ==========================================
    // Relasi
    // ==========================================

    /**
     * Pengajuan ini dibuat oleh satu user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Pengajuan ini untuk satu paket sekolah.
     */
    public function schoolPackage(): BelongsTo
    {
        return $this->belongsTo(SchoolPackage::class);
    }

    /**
     * Satu pengajuan punya satu catatan pembayaran.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Satu pengajuan punya satu e-ticket (setelah lunas).
     */
    public function eTicket(): HasOne
    {
        return $this->hasOne(ETicket::class);
    }

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * Hitung total harga: jumlah peserta × harga per orang dari paket.
     */
    public function calculateTotal(): float
    {
        return $this->participant_count * $this->schoolPackage->price_per_person;
    }

    /**
     * Apakah pengajuan sudah disetujui dan bisa dibayar?
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Apakah pengajuan masih menunggu review admin?
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Apakah pengajuan sudah lunas?
     */
    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    /**
     * Apakah pengajuan ditolak?
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }
}
