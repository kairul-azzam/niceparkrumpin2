<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F3F4EE]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') - The Nice Park Rumpin</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="h-full flex flex-col font-sans bg-[#F3F4EE] text-[#3D4337] antialiased selection:bg-[#1E3A2E] selection:text-[#FAFAF6]">
    {{-- Top Navbar Admin --}}
    <header class="bg-[#0F1F17] text-[#FAFAF6] sticky top-0 z-50 border-b border-[#C7CBB8]/15">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo & Brand --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo.png') }}"
                             alt="Logo The Nice Park Rumpin"
                             class="h-10 w-10 rounded-lg object-contain">
                        <div class="flex items-center gap-2">
                            <span class="font-serif font-semibold text-base tracking-tight text-[#FAFAF6]">The Nice Park Rumpin</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#1E3A2E] text-[#C7CBB8] border border-[#3E5A3F]/60">
                                ADMIN PANEL
                            </span>
                        </div>
                    </a>
                </div>

                {{-- Admin User Bar --}}
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" target="_blank" class="text-xs text-[#C7CBB8]/80 hover:text-[#FAFAF6] flex items-center gap-1 transition">
                        <span>Lihat Website</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>

                    <div class="h-4 w-px bg-[#C7CBB8]/20"></div>

                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-semibold text-[#FAFAF6] leading-none">{{ Auth::user()->name }}</div>
                        <div class="text-[11px] text-[#6B7F67] mt-0.5">{{ Auth::user()->email }}</div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                onclick="return confirm('Keluar dari Admin Panel?')"
                                class="px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#C7CBB8] bg-[#1E3A2E] hover:bg-[#3E5A3F] border border-[#3E5A3F]/60 transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="flex-grow flex flex-col md:flex-row max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 gap-6">
        {{-- Sidebar Menu Admin --}}
        <aside class="w-full md:w-64 shrink-0">
            <div class="bg-[#FAFAF6] rounded-3xl border border-[#C7CBB8] p-4 sticky top-24 space-y-1">
                <div class="px-3 py-2 text-[11px] font-bold tracking-wider text-[#6B7F67] uppercase">
                    Menu Utama
                </div>

                {{-- 1. Dashboard --}}
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#1E3A2E] text-[#FAFAF6] font-semibold' : 'text-[#3D4337] hover:text-[#0F1F17] hover:bg-[#F3F4EE]' }}">
                    <span>Dashboard</span>
                </a>

                {{-- 2. Kelola Tiket --}}
                <a href="{{ route('admin.tickets.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition {{ request()->routeIs('admin.tickets.*') ? 'bg-[#1E3A2E] text-[#FAFAF6] font-semibold' : 'text-[#3D4337] hover:text-[#0F1F17] hover:bg-[#F3F4EE]' }}">
                    <span>Kelola Tiket</span>
                </a>

                {{-- 3. Kelola Paket Sekolah --}}
                <a href="{{ route('admin.school-packages.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition {{ request()->routeIs('admin.school-packages.*') ? 'bg-[#1E3A2E] text-[#FAFAF6] font-semibold' : 'text-[#3D4337] hover:text-[#0F1F17] hover:bg-[#F3F4EE]' }}">
                    <span>Kelola Paket Sekolah</span>
                </a>

                {{-- 3b. Slide Fasilitas Beranda --}}
                <a href="{{ route('admin.facility-slides.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition {{ request()->routeIs('admin.facility-slides.*') ? 'bg-[#1E3A2E] text-[#FAFAF6] font-semibold' : 'text-[#3D4337] hover:text-[#0F1F17] hover:bg-[#F3F4EE]' }}">
                    <span>Slide Fasilitas</span>
                </a>

                <div class="pt-4 px-3 py-1.5 text-[11px] font-bold tracking-wider text-[#6B7F67] uppercase">
                    Transaksi & Pelayanan
                </div>

                {{-- 4. Pengajuan Sekolah --}}
                <a href="{{ route('admin.school-applications.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition {{ request()->routeIs('admin.school-applications.*') ? 'bg-[#1E3A2E] text-[#FAFAF6] font-semibold' : 'text-[#3D4337] hover:text-[#0F1F17] hover:bg-[#F3F4EE]' }}">
                    <span>Pengajuan Sekolah</span>
                </a>

                {{-- 5. Data Pesanan --}}
                <a href="{{ route('admin.orders.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-[#1E3A2E] text-[#FAFAF6] font-semibold' : 'text-[#3D4337] hover:text-[#0F1F17] hover:bg-[#F3F4EE]' }}">
                    <span>Data Pesanan</span>
                </a>

                {{-- 6. Data Pembayaran --}}
                <a href="{{ route('admin.payments.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition {{ request()->routeIs('admin.payments.*') ? 'bg-[#1E3A2E] text-[#FAFAF6] font-semibold' : 'text-[#3D4337] hover:text-[#0F1F17] hover:bg-[#F3F4EE]' }}">
                    <span>Pembayaran</span>
                </a>

                {{-- 7. E-Ticket --}}
                <a href="{{ route('admin.e-tickets.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition {{ request()->routeIs('admin.e-tickets.index') ? 'bg-[#1E3A2E] text-[#FAFAF6] font-semibold' : 'text-[#3D4337] hover:text-[#0F1F17] hover:bg-[#F3F4EE]' }}">
                    <span>E-Ticket Terbit</span>
                </a>

                {{-- 8. Scan QR Tiket --}}
                <a href="{{ route('admin.e-tickets.scan') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition {{ request()->routeIs('admin.e-tickets.scan*') ? 'bg-[#1E3A2E] text-[#FAFAF6] font-semibold' : 'text-[#3D4337] hover:text-[#0F1F17] hover:bg-[#F3F4EE]' }}">
                    <span>Scan QR Tiket</span>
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
