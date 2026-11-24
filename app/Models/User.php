<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi massal (mass assignment).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'admin' atau 'customer'
    ];

    /**
     * Kolom yang disembunyikan saat model diubah ke JSON/array.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed', // Password otomatis di-hash saat disimpan
        ];
    }

    // ==========================================
    // Role Constants
    // ==========================================

    const ROLE_ADMIN    = 'admin';
    const ROLE_CUSTOMER = 'customer';

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * Cek apakah user adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Cek apakah user adalah customer.
     */
    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    // ==========================================
    // Relasi (Relationships)
    // ==========================================

    /**
     * Satu user bisa punya banyak pesanan (orders).
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Satu user bisa punya banyak pengajuan sekolah.
     */
    public function schoolApplications(): HasMany
    {
        return $this->hasMany(SchoolApplication::class);
    }
}
