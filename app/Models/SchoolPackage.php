<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolPackage extends Model
{
    /** @use HasFactory<\Database\Factories\SchoolPackageFactory> */
    use HasFactory;

    /**
     * Kolom yang boleh diisi massal.
     */
    protected $fillable = [
        'name',
        'description',
        'price_per_person',
        'minimum_participants',
        'image',
    ];

    /**
     * Casting tipe data.
     */
    protected function casts(): array
    {
        return [
            'price_per_person'     => 'decimal:2',
            'minimum_participants' => 'integer',
        ];
    }

    // ==========================================
    // Relasi
    // ==========================================

    /**
     * Satu paket sekolah bisa dipilih di banyak pengajuan.
     */
    public function schoolApplications(): HasMany
    {
        return $this->hasMany(SchoolApplication::class);
    }

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * Hitung total harga untuk sejumlah peserta.
     * Total harga paket tidak disimpan di kolom tersendiri,
     * melainkan dihitung dari participant_count × price_per_person.
     */
    public function calculateTotal(int $participantCount): float
    {
        return $this->price_per_person * $participantCount;
    }

    /**
     * Ambil URL gambar paket.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path('images/packages/' . $this->image))) {
            return asset('images/packages/' . $this->image);
        }

        return asset('images/default-package.png');
    }
}
