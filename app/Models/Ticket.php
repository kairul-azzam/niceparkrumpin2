<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    /** @use HasFactory<\Database\Factories\TicketFactory> */
    use HasFactory;

    /**
     * Kolom yang boleh diisi massal.
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'original_price',
        'stock',
        'image',
        'image_position',
    ];

    /**
     * Casting tipe data.
     */
    protected function casts(): array
    {
        return [
            'price'          => 'decimal:2',
            'original_price' => 'decimal:2',
            'stock'          => 'integer',
        ];
    }

    // ==========================================
    // Relasi
    // ==========================================

    /**
     * Satu tiket bisa ada di banyak detail pesanan.
     */
    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * Cek apakah tiket ini sedang mendapatkan diskon potongan harga.
     */
    public function hasDiscount(): bool
    {
        return ! is_null($this->original_price) && (float) $this->original_price > (float) $this->price;
    }

    /**
     * Menghitung persentase diskon (contoh: 20%).
     */
    public function getDiscountPercentageAttribute(): int
    {
        if (! $this->hasDiscount()) {
            return 0;
        }

        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }

    /**
     * Menghitung nominal rupiah yang dihemat pembeli.
     */
    public function getSavingsAmountAttribute(): float
    {
        if (! $this->hasDiscount()) {
            return 0.0;
        }

        return (float) ($this->original_price - $this->price);
    }

    /**
     * Cek apakah stok tiket cukup untuk jumlah yang diminta.
     */
    public function hasStock(int $quantity): bool
    {
        return $this->stock >= $quantity;
    }

    /**
     * Ambil URL gambar tiket (atau gambar default jika tidak ada).
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path('images/tickets/' . $this->image))) {
            return asset('images/tickets/' . $this->image);
        }

        // Gambar default jika belum diupload
        return asset('images/default-ticket.png');
    }
}
