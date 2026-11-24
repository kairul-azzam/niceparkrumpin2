<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk integrasi payment gateway Midtrans Sandbox.
    | Semua nilai sensitif diambil dari file .env, BUKAN ditulis langsung di sini.
    |
    */

    // Kunci server: digunakan di backend untuk membuat transaksi
    'server_key' => env('MIDTRANS_SERVER_KEY', ''),

    // Kunci klien: digunakan di frontend (Snap.js) untuk tampilan pembayaran
    'client_key' => env('MIDTRANS_CLIENT_KEY', ''),

    // false = sandbox/uji coba, true = production/live (jangan ubah saat development!)
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),

    // Sanitasi input otomatis dari Midtrans
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),

    // 3D Secure: lapisan keamanan tambahan untuk transaksi kartu kredit
    'is_3ds' => env('MIDTRANS_IS_3DS', true),
];
