<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Buat akun-akun uji untuk development dan presentasi.
     * Semua password: "password"
     */
    public function run(): void
    {
        // ---- Admin ----
        User::create([
            'name'     => 'Admin The Nice Park',
            'email'    => 'admin@niceparkrumpin.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ---- Customer 1 ----
        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@example.com',
            'password' => Hash::make('password'),
            'role'     => 'customer',
        ]);

        // ---- Customer 2 ----
        User::create([
            'name'     => 'Siti Rahayu',
            'email'    => 'siti@example.com',
            'password' => Hash::make('password'),
            'role'     => 'customer',
        ]);
    }
}
