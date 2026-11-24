<?php

namespace App\Providers;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\SchoolApplication;
use App\Policies\ETicketPolicy;
use App\Policies\OrderPolicy;
use App\Policies\SchoolApplicationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     * Method ini dipanggil otomatis saat aplikasi pertama kali jalan.
     */
    public function boot(): void
    {
        // Mendaftarkan Policy secara eksplisit untuk menjamin otorisasi kepemilikan data (Rule 403)
        Gate::policy(ETicket::class, ETicketPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(SchoolApplication::class, SchoolApplicationPolicy::class);

        // Konfigurasi Midtrans menggunakan nilai dari config/midtrans.php
        // yang membaca dari file .env — kunci rahasia tidak pernah ditulis di sini
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized  = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds        = config('midtrans.is_3ds');
    }
}
