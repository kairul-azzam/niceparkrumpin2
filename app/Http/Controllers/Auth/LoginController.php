<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Menampilkan formulir login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses percobaan login user.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        // Percobaan autentikasi dengan credentials yang diberikan
        if (Auth::attempt($credentials, $remember)) {
            // Regenerate session untuk menghindari serangan Session Fixation
            $request->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            // Cek role untuk menentukan tujuan redirect
            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang kembali, Administrator ' . $user->name . '!');
            }

            return redirect()->intended(route('home'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        // Jika kredensial salah, kembalikan dengan pesan error
        return back()->withInput($request->only('email', 'remember'))->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ]);
    }

    /**
     * Memproses keluar (logout) dari sistem.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // 1. Keluarkan user dari autentikasi Laravel
        Auth::logout();

        // 2. Hancurkan data session yang ada
        $request->session()->invalidate();

        // 3. Buat ulang CSRF token baru demi keamanan
        $request->session()->regenerateToken();

        // 4. Arahkan kembali ke halaman beranda
        return redirect()->route('home')->with('info', 'Anda telah berhasil keluar dari akun.');
    }
}
