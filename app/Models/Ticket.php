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
        'stock',
        'image',
    ];

    /**
     * Casting tipe data.
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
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
