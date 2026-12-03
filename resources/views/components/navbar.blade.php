<nav class="park-nav sticky top-0 z-50">
    <div class="park-shell">
        <div class="flex h-[76px] items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo The Nice Park Rumpin" class="-my-2 h-16 w-16 object-contain">
                <span class="leading-none">
                    <span class="brand-name block">The Nice Park</span>
                    <span class="mt-1 block text-xs font-semibold text-[#5F8F5A]">Playground &amp; Mini Zoo, Rumpin</span>
                </span>
            </a>

            <div class="hidden items-center gap-1 lg:flex">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
                @if (!Auth::check() || Auth::user()->isCustomer())
                    <a href="{{ route('tickets.index') }}" class="nav-link {{ request()->routeIs('tickets.*') ? 'is-active' : '' }}">Tiket Umum</a>
                    <a href="{{ route('school-packages.index') }}" class="nav-link {{ request()->routeIs('school-packages.*') ? 'is-active' : '' }}">Paket Sekolah</a>
                @endif
                @auth
                    @if (Auth::user()->isCustomer())
                        <a href="{{ route('customer.orders.index') }}" class="nav-link {{ request()->routeIs('customer.orders.*') ? 'is-active' : '' }}">Pesanan Saya</a>
                        <a href="{{ route('customer.e-tickets.index') }}" class="nav-link {{ request()->routeIs('customer.e-tickets.*') ? 'is-active' : '' }}">E-Ticket</a>
                    @else
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Admin</a>
                    @endif
                @endauth
            </div>

            <div class="hidden items-center gap-2 lg:flex">
                @guest
                    <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                    <a href="{{ route('register') }}" class="park-button park-button-dark !min-h-11 !px-5 !text-sm">Daftar</a>
                @else
                    <span class="max-w-36 truncate text-sm font-bold text-[#17331F]">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="grid h-10 w-10 place-items-center rounded-full border-2 border-[#CFE6BD] text-[#17331F] transition hover:bg-[#E4F3D8]" title="Keluar" aria-label="Keluar">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                @endguest
            </div>

            <button type="button" id="mobile-menu-btn" class="grid h-11 w-11 place-items-center rounded-full border-2 border-[#CFE6BD] text-[#17331F] lg:hidden" aria-label="Buka menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden border-t-2 border-[#CFE6BD] bg-white lg:hidden">
        <div class="park-shell grid gap-1 py-4">
            <a href="{{ route('home') }}" class="nav-link">Beranda</a>
            @if (!Auth::check() || Auth::user()->isCustomer())
                <a href="{{ route('tickets.index') }}" class="nav-link">Tiket Umum</a>
                <a href="{{ route('school-packages.index') }}" class="nav-link">Paket Sekolah</a>
            @endif
            @auth
                @if (Auth::user()->isCustomer())
                    <a href="{{ route('customer.orders.index') }}" class="nav-link">Pesanan Saya</a>
                    <a href="{{ route('customer.school-applications.index') }}" class="nav-link">Pengajuan Saya</a>
                    <a href="{{ route('customer.e-tickets.index') }}" class="nav-link">E-Ticket Saya</a>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t-2 border-[#E4F3D8] pt-3">
                    @csrf
                    <button type="submit" class="w-full rounded-full bg-[#E4F3D8] px-4 py-3 text-left text-sm font-bold text-[#17331F]">Keluar</button>
                </form>
            @else
                <div class="mt-2 grid grid-cols-2 gap-2 border-t-2 border-[#E4F3D8] pt-3">
                    <a href="{{ route('login') }}" class="park-button park-button-light !min-h-11 !text-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="park-button park-button-dark !min-h-11 !text-sm">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    if (button && menu) {
        button.addEventListener('click', () => menu.classList.toggle('hidden'));
    }
});
</script>
