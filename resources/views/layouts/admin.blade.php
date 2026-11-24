<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-stone-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') - The Nice Park Rumpin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="h-full flex flex-col font-sans text-stone-800 antialiased selection:bg-emerald-500 selection:text-white">
    {{-- Top Navbar Admin --}}
    <header class="bg-stone-900 text-white sticky top-0 z-50 border-b border-stone-800">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo & Brand --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-emerald-500 flex items-center justify-center font-bold text-white text-sm">
                            NP
                        </span>
                        <div>
                            <span class="font-bold text-base tracking-tight text-white">The Nice Park Rumpin</span>
                            <span class="ml-2 px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-950 text-emerald-300 border border-emerald-800">
                                ADMIN PANEL
                            </span>
                        </div>
                    </a>
                </div>

                {{-- Admin User Bar --}}
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" target="_blank" class="text-xs text-stone-400 hover:text-white flex items-center gap-1 transition">
                        <span>Lihat Website</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>

                    <div class="h-4 w-px bg-stone-700"></div>

                    <div class="text-right">
                        <div class="text-sm font-semibold text-white leading-none">{{ Auth::user()->name }}</div>
                        <div class="text-[11px] text-stone-400 mt-0.5">{{ Auth::user()->email }}</div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                onclick="return confirm('Keluar dari Admin Panel?')"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-300 bg-rose-950/60 hover:bg-rose-900 border border-rose-800 transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="flex-grow flex flex-col md:flex-row max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 gap-6">
        {{-- Sidebar Menu Admin --}}
        <aside class="w-full md:w-64 shrink-0">
            <div class="bg-white rounded-2xl shadow-xs border border-stone-200 p-4 sticky top-24 space-y-1">
                <div class="px-3 py-2 text-[11px] font-bold tracking-wider text-stone-400 uppercase">
                    Menu Utama
                </div>

                {{-- 1. Dashboard --}}
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                    <span class="text-lg">📊</span>
                    <span>Dashboard</span>
                </a>

                {{-- 2. Kelola Tiket --}}
                <a href="{{ route('admin.tickets.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.tickets.*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                    <span class="text-lg">🎟️</span>
                    <span>Kelola Tiket</span>
                </a>

                {{-- 3. Kelola Paket Sekolah --}}
                <a href="{{ route('admin.school-packages.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.school-packages.*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                    <span class="text-lg">🎒</span>
                    <span>Kelola Paket Sekolah</span>
                </a>

                <div class="pt-3 px-3 py-1 text-[11px] font-bold tracking-wider text-stone-400 uppercase">
                    Transaksi & Pelayanan
                </div>

                {{-- 4. Pengajuan Sekolah --}}
                <a href="{{ route('admin.school-applications.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.school-applications.*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                    <span class="text-lg">📋</span>
                    <span>Pengajuan Sekolah</span>
                </a>

                {{-- 5. Data Pesanan --}}
                <a href="{{ route('admin.orders.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                    <span class="text-lg">🛒</span>
                    <span>Data Pesanan</span>
                </a>

                {{-- 6. Data Pembayaran --}}
                <a href="{{ route('admin.payments.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.payments.*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                    <span class="text-lg">💳</span>
                    <span>Pembayaran</span>
                </a>

                {{-- 7. E-Ticket --}}
                <a href="{{ route('admin.e-tickets.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.e-tickets.*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                    <span class="text-lg">🎫</span>
                    <span>E-Ticket Terbit</span>
                </a>
            </div>
        </aside>

        {{-- Main Admin Content Area --}}
        <main class="flex-grow min-w-0">
            @include('components.flash-messages')

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
