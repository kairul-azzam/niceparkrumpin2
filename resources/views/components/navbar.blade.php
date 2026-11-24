<nav class="bg-white/95 backdrop-blur-md border-b border-stone-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            {{-- Logo Brand --}}
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <span class="w-9 h-9 rounded-xl bg-emerald-600 group-hover:bg-emerald-700 transition flex items-center justify-center text-white font-bold text-lg shadow-sm shadow-emerald-200">
                        NP
                    </span>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-stone-900 text-base tracking-tight group-hover:text-emerald-700 transition leading-tight">
                            The Nice Park
                        </span>
                        <span class="text-[11px] font-medium text-emerald-700 tracking-wider uppercase -mt-0.5">
                            Rumpin, Bogor
                        </span>
                    </div>
                </a>

                {{-- Menu Navigasi Utama (Kiri) --}}
                <div class="hidden md:flex md:items-center md:ml-8 space-x-1">
                    {{-- Beranda untuk semua pengunjung --}}
                    <a href="{{ route('home') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('home') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                        Beranda
                    </a>

                    {{-- Menu Katalog (untuk Guest dan Customer) --}}
                    @if (!Auth::check() || Auth::user()->isCustomer())
                        <a href="{{ route('tickets.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('tickets.*') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Tiket Umum
                        </a>
                        <a href="{{ route('school-packages.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('school-packages.*') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Paket Sekolah
                        </a>
                    @endif

                    {{-- Menu Khusus Admin di Topbar jika berada di layout umum --}}
                    @if (Auth::check() && Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Dashboard Admin
                        </a>
                        <a href="{{ route('admin.tickets.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.tickets.*') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Kelola Tiket
                        </a>
                        <a href="{{ route('admin.school-packages.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.school-packages.*') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Kelola Paket
                        </a>
                        <a href="{{ route('admin.school-applications.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.school-applications.*') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Pengajuan Sekolah
                        </a>
                    @endif
                </div>
            </div>

            {{-- Navigasi Sisi Kanan (Akun / Auth) --}}
            <div class="hidden md:flex md:items-center md:space-x-3">
                @guest
                    {{-- TAMPILAN GUEST: Tombol Masuk & Daftar --}}
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 text-sm font-semibold text-stone-700 hover:text-stone-900 hover:bg-stone-100 rounded-lg transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm shadow-emerald-200 transition">
                        Daftar Akun
                    </a>
                @else
                    {{-- TAMPILAN USER LOGIN (Customer atau Admin) --}}
                    @if (Auth::user()->isCustomer())
                        {{-- Menu Customer --}}
                        <a href="{{ route('customer.orders.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('customer.orders.*') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Pesanan Saya
                        </a>
                        <a href="{{ route('customer.school-applications.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('customer.school-applications.*') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Pengajuan Saya
                        </a>
                        <a href="{{ route('customer.e-tickets.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('customer.e-tickets.*') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            E-Ticket Saya
                        </a>
                    @endif

                    {{-- Profil User & Logout --}}
                    <div class="flex items-center pl-3 border-l border-stone-200 gap-3">
                        <div class="text-right">
                            <div class="text-sm font-semibold text-stone-900 leading-none">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="text-[11px] font-medium text-emerald-600 uppercase tracking-wider mt-0.5">
                                {{ Auth::user()->role === 'admin' ? '🛡️ Administrator' : '👤 Pengunjung' }}
                            </div>
                        </div>

                        {{-- Tombol Logout --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    onclick="return confirm('Apakah Anda yakin ingin keluar?')"
                                    class="p-2 text-stone-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition"
                                    title="Keluar (Logout)">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @endguest
            </div>

            {{-- Tombol Mobile Menu --}}
            <div class="flex items-center md:hidden">
                <button type="button"
                        id="mobile-menu-btn"
                        class="p-2 rounded-lg text-stone-600 hover:text-stone-900 hover:bg-stone-100 focus:outline-none"
                        aria-label="Toggle Menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu Container --}}
    <div id="mobile-menu" class="hidden md:hidden border-t border-stone-200 bg-white px-4 pt-2 pb-4 space-y-1">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-stone-700 hover:bg-stone-50">
            Beranda
        </a>

        @if (!Auth::check() || Auth::user()->isCustomer())
            <a href="{{ route('tickets.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-stone-700 hover:bg-stone-50">
                Tiket Umum
            </a>
            <a href="{{ route('school-packages.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-stone-700 hover:bg-stone-50">
                Paket Sekolah
            </a>
        @endif

        @auth
            @if (Auth::user()->isCustomer())
                <a href="{{ route('customer.orders.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-stone-700 hover:bg-stone-50">
                    Pesanan Saya
                </a>
                <a href="{{ route('customer.school-applications.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-stone-700 hover:bg-stone-50">
                    Pengajuan Saya
                </a>
                <a href="{{ route('customer.e-tickets.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-stone-700 hover:bg-stone-50">
                    E-Ticket Saya
                </a>
            @else
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-stone-700 hover:bg-stone-50">
                    Dashboard Admin
                </a>
                <a href="{{ route('admin.tickets.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-stone-700 hover:bg-stone-50">
                    Kelola Tiket
                </a>
                <a href="{{ route('admin.school-packages.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-stone-700 hover:bg-stone-50">
                    Kelola Paket
                </a>
                <a href="{{ route('admin.school-applications.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-stone-700 hover:bg-stone-50">
                    Pengajuan Sekolah
                </a>
            @endif

            <div class="pt-4 border-t border-stone-200">
                <div class="px-3 text-sm font-semibold text-stone-900">{{ Auth::user()->name }}</div>
                <div class="px-3 text-xs text-stone-500 mb-2">{{ Auth::user()->email }} ({{ Auth::user()->role }})</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-base font-medium text-rose-600 hover:bg-rose-50 rounded-lg">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        @else
            <div class="pt-4 border-t border-stone-200 space-y-2">
                <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2 text-sm font-semibold text-stone-700 bg-stone-100 hover:bg-stone-200 rounded-lg">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="block w-full text-center px-4 py-2 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm">
                    Daftar Akun
                </a>
            </div>
        @endauth
    </div>
</nav>

<script>
    // Toggle menu mobile sederhana
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if (btn && menu) {
            btn.addEventListener('click', function () {
                menu.classList.toggle('hidden');
            });
        }
    });
</script>
