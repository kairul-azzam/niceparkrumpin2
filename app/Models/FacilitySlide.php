<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FacilitySlide extends Model
{
    /**
     * Kolom yang dapat diisi massal.
     */
    protected $fillable = [
        'title',
        'caption',
        'image',
        'sort_order',
        'is_active',
    ];

    /**
     * Casting tipe data atribut.
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active'  => 'boolean',
        ];
    }

    /**
     * Scope slide yang aktif dan terurut untuk tampilan beranda.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
