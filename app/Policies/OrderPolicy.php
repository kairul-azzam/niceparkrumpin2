<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Tentukan apakah user boleh melihat daftar pesanan.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Tentukan apakah user boleh melihat detail pesanan tertentu.
     * Admin boleh melihat semua pesanan.
     * Customer HANYA boleh melihat pesanan miliknya sendiri.
     */
    public function view(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $order->user_id;
    }

    /**
     * Tentukan apakah user boleh membuat pesanan baru.
     * Hanya pengguna dengan role customer yang boleh membuat pesanan.
     */
    public function create(User $user): bool
    {
        return $user->isCustomer();
    }
}
