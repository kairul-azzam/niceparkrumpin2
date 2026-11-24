<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman formulir registrasi.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Memproses data pendaftaran akun baru.
     * Semua pendaftar otomatis berstatus 'customer' (bukan admin).
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        // 1. Simpan user baru ke database
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password, // Otomatis di-hash oleh model User (casting 'password' => 'hashed')
            'role'     => 'customer',          // Default akun adalah customer
        ]);

        // 2. Langsung login setelah berhasil mendaftar
        Auth::login($user);

        // 3. Regenerate session ID demi keamanan (mencegah Session Fixation)
        $request->session()->regenerate();

        // 4. Arahkan ke beranda dengan pesan sukses
        return redirect()->route('home')->with('success', 'Selamat datang di The Nice Park Rumpin! Akun Anda berhasil didaftarkan.');
    }
}
