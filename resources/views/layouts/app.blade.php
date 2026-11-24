<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-stone-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'The Nice Park Rumpin - Wisata Rekreasi & Edukasi')</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    {{-- Vite Assets (Tailwind CSS v4 + JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="h-full flex flex-col font-sans text-stone-800 antialiased selection:bg-emerald-500 selection:text-white">
    {{-- Navbar Konsisten --}}
    @include('components.navbar')

    {{-- Flash Notification Alerts --}}
    @include('components.flash-messages')

    {{-- Main Content --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-stone-900 text-stone-300 mt-16 border-t border-stone-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                {{-- Kolom Brand --}}
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-bold text-sm">
                            NP
                        </span>
                        <span class="font-bold text-lg text-white">The Nice Park Rumpin</span>
                    </div>
                    <p class="text-sm text-stone-400 max-w-md leading-relaxed">
                        Destinasi wisata alam, rekreasi keluarga, dan wahana edukasi sekolah terpadu di kawasan asri Rumpin, Kabupaten Bogor.
                    </p>
                    <div class="text-xs text-stone-500">
                        📍 Jl. Raya Rumpin, Kabupaten Bogor, Jawa Barat.
                    </div>
                </div>

                {{-- Kolom Menu Cepat --}}
                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Layanan Tiket</h3>
                    <ul class="space-y-2 text-sm">
                        <li>
                            <a href="{{ route('tickets.index') }}" class="hover:text-emerald-400 transition">Tiket Umum</a>
                        </li>
                        <li>
                            <a href="{{ route('school-packages.index') }}" class="hover:text-emerald-400 transition">Paket Kunjungan Sekolah</a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="hover:text-emerald-400 transition">Cek Status Pesanan</a>
                        </li>
                    </ul>
                </div>

                {{-- Kolom Jam Operasional --}}
                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Jam Buka</h3>
                    <ul class="space-y-2 text-sm text-stone-400">
                        <li>Senin - Jumat: <span class="text-white font-medium">08.00 - 17.00 WIB</span></li>
                        <li>Sabtu - Minggu: <span class="text-white font-medium">07.30 - 18.00 WIB</span></li>
                        <li class="pt-2 text-xs text-emerald-400">Hari Libur Nasional Tetap Buka</li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-stone-800 flex flex-col sm:flex-row justify-between items-center text-xs text-stone-500">
                <p>&copy; {{ date('Y') }} The Nice Park Rumpin. Proyek Uji Sertifikasi Kompetensi SMK.</p>
                <p class="mt-2 sm:mt-0">Ditenagai oleh Laravel 13 & Midtrans Payment Gateway</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
