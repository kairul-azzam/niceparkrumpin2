<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'The Nice Park Rumpin - Seluncuran Pelangi & Taman Bermain')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- Fonts: Baloo 2 (judul, bulat seperti logo) + Figtree (teks) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="min-h-full flex flex-col font-sans antialiased selection:bg-[#FFC72C] selection:text-[#17331F]">
    @include('components.navbar')

    @include('components.flash-messages')

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="park-footer mt-24">
        <svg class="footer-hill" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 60V34C180 6 330 4 520 26S880 58 1080 34 1330 6 1440 22V60Z" fill="#17331F"/>
        </svg>
        <div class="park-shell py-14">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-[1.5fr_.7fr_.9fr]">
                <div class="space-y-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-4">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo The Nice Park Rumpin" class="h-20 w-20 object-contain">
                        <span class="font-serif text-2xl font-extrabold leading-none text-white">The Nice Park<br><span class="text-base font-semibold text-[#FFC72C]">Rumpin, Bogor</span></span>
                    </a>
                    <p class="max-w-md text-sm leading-7 text-[#CFE6BD]">
                        Taman bermain dan mini zoo di Rumpin, Kabupaten Bogor. Ada seluncuran pelangi, go-kart, playground, dan mini zoo untuk keluarga maupun rombongan sekolah.
                    </p>
                </div>
                <div>
                    <h3 class="mb-4 font-serif text-lg font-bold text-[#FFC72C]">Jelajahi</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('tickets.index') }}" class="hover:text-[#FFC72C]">Tiket Umum</a></li>
                        <li><a href="{{ route('school-packages.index') }}" class="hover:text-[#FFC72C]">Paket Sekolah</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#FFC72C]">Pesanan Saya</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="mb-4 font-serif text-lg font-bold text-[#FFC72C]">Jam buka</h3>
                    <ul class="space-y-3 text-sm">
                        <li>Senin - Jumat <span class="block font-bold text-white">08.00 - 17.00 WIB</span></li>
                        <li>Sabtu - Minggu <span class="block font-bold text-white">07.30 - 18.00 WIB</span></li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 flex flex-col gap-2 border-t border-white/15 pt-6 text-xs text-[#9DBF8E] sm:flex-row sm:justify-between">
                <p>&copy; {{ date('Y') }} The Nice Park Rumpin. Seluruh hak cipta dilindungi.</p>
                <p>Rumpin, Kabupaten Bogor</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
