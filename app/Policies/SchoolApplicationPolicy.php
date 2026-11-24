<?php

namespace App\Policies;

use App\Models\SchoolApplication;
use App\Models\User;

class SchoolApplicationPolicy
{
    /**
     * Tentukan apakah user boleh melihat daftar pengajuan sekolah.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Tentukan apakah user boleh melihat detail pengajuan tertentu.
     * Admin boleh melihat semua pengajuan sekolah.
     * Customer HANYA boleh melihat pengajuan miliknya sendiri.
     */
    public function view(User $user, SchoolApplication $application): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $application->user_id;
    }

    /**
     * Hanya customer yang boleh membuat pengajuan sekolah.
     */
    public function create(User $user): bool
    {
        return $user->isCustomer();
    }

    /**
     * Hanya admin yang boleh menyetujui atau menolak pengajuan sekolah.
     */
    public function review(User $user): bool
    {
        return $user->isAdmin();
    }
}
