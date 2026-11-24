<?php

namespace App\Policies;

use App\Models\ETicket;
use App\Models\User;

class ETicketPolicy
{
    /**
     * Tentukan apakah user boleh melihat daftar e-ticket.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Tentukan apakah user boleh melihat/mencetak e-ticket tertentu.
     * Admin berhak melihat semua e-ticket.
     * Customer HANYA berhak melihat e-ticket miliknya sendiri.
     */
    public function view(User $user, ETicket $eTicket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Cek kepemilikan melalui Order atau SchoolApplication
        if ($eTicket->order && $eTicket->order->user_id === $user->id) {
            return true;
        }

        if ($eTicket->schoolApplication && $eTicket->schoolApplication->user_id === $user->id) {
            return true;
        }

        return false;
    }
}
