<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Tentukan apakah user berhak melakukan request ini.
     * Siapa saja (guest) boleh mendaftar.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi input untuk formulir pendaftaran akun baru.
     */
    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // Wajib ada password_confirmation
        ];
    }

    /**
     * Pesan error kustom dalam Bahasa Indonesia yang mudah dipahami.
     */
    public function messages(): array
    {
        return [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'name.max'          => 'Nama lengkap maksimal 255 karakter.',
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid (contoh: nama@email.com).',
            'email.unique'      => 'Email ini sudah terdaftar. Silakan gunakan email lain atau login.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min'      => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.confirmed'=> 'Konfirmasi kata sandi tidak cocok.',
        ];
    }
}
