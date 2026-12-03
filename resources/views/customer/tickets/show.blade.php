@extends('layouts.app')

@section('title', $ticket->name . ' - Detail Tiket The Nice Park Rumpin')

@section('content')
<div class="park-shell py-10">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-[#6B7F67] mb-7">
        <a href="{{ route('home') }}" class="hover:text-[#1E3A2E] transition">Beranda</a>
        <span>/</span>
        <a href="{{ route('tickets.index') }}" class="hover:text-[#1E3A2E] transition">Katalog Tiket</a>
        <span>/</span>
        <span class="text-[#0F1F17] font-semibold truncate">{{ $ticket->name }}</span>
    </nav>

    {{-- Detail Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        {{-- Kolom Kiri: Foto Tiket & Deskripsi (Terlihat Bersamaan) --}}
        <div class="lg:col-span-7 space-y-5">
            {{-- Foto Utama --}}
            <div class="h-60 sm:h-72 rounded-[24px] bg-[#E4F3D8] border-2 border-[#CFE6BD] shadow-[0_6px_0_rgba(46,125,50,.12)] overflow-hidden flex items-center justify-center relative">
                @if ($ticket->image && file_exists(public_path('images/tickets/' . $ticket->image)))
                    <img src="{{ asset('images/tickets/' . $ticket->image) }}"
                         alt="{{ $ticket->name }}"
                         style="object-position: {{ $ticket->image_position ?? '50% 50%' }};"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-[linear-gradient(135deg,#F25C54,#F7A531,#FFD93D,#4CBF5B,#3FA7F5)] text-white flex items-center justify-center">
                        <svg class="h-20 w-20 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                    </div>
                @endif

                @if ($ticket->hasDiscount())
                    <div class="absolute top-3.5 left-3.5 z-10">
                        <span class="inline-flex -rotate-3 items-center gap-1.5 rounded-xl border-2 border-white bg-gradient-to-br from-[#F25C54] via-[#EE4B43] to-[#F7A531] px-3 py-1.5 font-serif text-xs font-extrabold tracking-wide text-white shadow-[0_4px_0_rgba(23,51,31,0.3)]">
                            <svg class="h-3.5 w-3.5 text-[#FFC72C]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                            </svg>
                            <span>PROMO HEMAT {{ $ticket->discount_percentage }}%</span>
                        </span>
                    </div>
                @endif

                <div class="absolute top-3.5 right-3.5 z-10">
                    @if ($ticket->stock > 0)
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/95 text-[#17331F] border-2 border-[#CFE6BD] shadow-xs">
                            Tersedia: {{ number_format($ticket->stock) }} tiket
                        </span>
                    @else
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#17331F] text-white shadow-xs">
                            Stok Habis
                        </span>
                    @endif
                </div>
            </div>

            {{-- Deskripsi Tiket --}}
            <div class="park-card p-5 sm:p-6 space-y-4">
                <h2 class="font-serif text-xl font-extrabold text-[#17331F]">Deskripsi &amp; Fasilitas Tiket</h2>
                <div class="text-sm text-[#2C4A31] leading-relaxed whitespace-pre-line">{{ $ticket->description }}</div>

                <div class="pt-4 border-t border-[#CFE6BD]">
                    <h3 class="text-xs font-extrabold text-[#5F8F5A] uppercase tracking-wider mb-2.5">Ketentuan Tiket:</h3>
                    <ul class="space-y-2 text-xs text-[#2C4A31]">
                        <li class="flex items-center gap-2.5">
                            <span class="text-[#2E7D32] font-bold">✓</span>
                            <span>Berlaku hanya pada tanggal kunjungan yang dipilih saat pemesanan.</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="text-[#2E7D32] font-bold">✓</span>
                            <span>Satu e-ticket dapat digunakan untuk jumlah tiket yang dipesan dalam satu invoice.</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="text-[#2E7D32] font-bold">✓</span>
                            <span>Wajib menunjukkan kode QR e-ticket pada petugas di gerbang masuk.</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="text-[#2E7D32] font-bold">✓</span>
                            <span>Tiket yang sudah dibayar tidak dapat dibatalkan atau dipindahtangankan.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Card Aksi Pemesanan (Sticky) --}}
        <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-24">
            <div class="park-card p-6 sm:p-8 space-y-6">
                <div>
                    <span class="text-xs font-bold text-[#1E3A2E] bg-[#C7CBB8]/40 px-3 py-1 rounded-full border border-[#C7CBB8] inline-block mb-3">
                        Tiket Reguler Resmi
                    </span>
                    <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0F1F17]">
                        {{ $ticket->name }}
                    </h1>
                </div>

                {{-- Harga & Diskon --}}
                @if ($ticket->hasDiscount())
                    <div class="p-5 rounded-2xl bg-[#C7CBB8]/30 border border-[#C7CBB8] space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-[#1E3A2E] uppercase tracking-wider">
                                Tarif Promo Terbatas
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#1E3A2E] text-[#C7CBB8]">
                                HEMAT {{ $ticket->discount_percentage }}%
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between pt-1">
                            <span class="text-xs text-[#6B7F67]">Harga Normal:</span>
                            <span class="text-sm line-through text-[#6B7F67] font-semibold">
                                Rp {{ number_format($ticket->original_price, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between pt-1.5 border-t border-[#C7CBB8]">
                            <span class="text-xs font-bold text-[#0F1F17]">Tarif Sekarang:</span>
                            <div class="text-right">
                                <span class="text-2xl sm:text-3xl font-extrabold text-[#1E3A2E]">
                                    Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-[#6B7F67]">/orang</span>
                            </div>
                        </div>
                        <div class="text-right text-[11px] text-[#3E5A3F] font-bold pt-0.5">
                            Hemat Rp {{ number_format($ticket->savings_amount, 0, ',', '.') }} per tiket
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-2xl bg-[#F3F4EE] border border-[#C7CBB8] flex items-baseline justify-between">
                        <span class="text-xs font-semibold text-[#6B7F67] uppercase">Tarif Masuk</span>
                        <div class="text-right">
                            <span class="text-2xl sm:text-3xl font-extrabold text-[#1E3A2E]">
                                Rp {{ number_format($ticket->price, 0, ',', '.') }}
                            </span>
                            <span class="text-xs text-[#6B7F67]">/orang</span>
                        </div>
                    </div>
                @endif

                {{-- Status Tindakan Pemesanan --}}
                @if ($ticket->stock <= 0)
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs text-center font-medium">
                        Mohon maaf, persediaan stok tiket untuk kategori ini saat ini sedang habis.
                    </div>
                @else
                    @guest
                        <div class="space-y-3">
                            <div class="p-4 rounded-2xl bg-[#C7CBB8]/30 border border-[#C7CBB8] text-[#3D4337] text-xs leading-relaxed">
                                <strong class="text-[#0F1F17]">Ingin memesan tiket ini?</strong><br>
                                Silakan masuk ke akun pengunjung atau daftar akun baru terlebih dahulu untuk melanjutkan pemesanan.
                            </div>
                            <a href="{{ route('login') }}"
                               class="block w-full py-3.5 text-center font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] rounded-full transition text-sm">
                                Masuk untuk Memesan
                            </a>
                            <a href="{{ route('register') }}"
                               class="block w-full py-2.5 text-center font-semibold text-[#1E3A2E] hover:bg-[#C7CBB8]/30 rounded-full transition text-xs">
                                Belum punya akun? Daftar gratis
                            </a>
                        </div>
                    @else
                        @if (Auth::user()->isCustomer())
                            <div class="space-y-4">
                                <div class="p-4 rounded-2xl bg-[#C7CBB8]/30 border border-[#C7CBB8] text-[#3D4337] text-xs leading-relaxed">
                                    <div class="font-bold text-[#0F1F17] mb-1">Siap berkunjung ke The Nice Park?</div>
                                    Tentukan tanggal kunjungan dan jumlah tiket yang Anda butuhkan pada formulir pemesanan.
                                </div>

                                <a href="{{ route('customer.orders.create', ['ticket_id' => $ticket->id]) }}"
                                   class="block w-full py-3.5 text-center font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] rounded-full transition text-sm">
                                    Lanjut Pesan Tiket Ini &rarr;
                                </a>
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-[#F3F4EE] border border-[#C7CBB8] text-[#3D4337] text-xs">
                                Anda login sebagai <strong>Administrator</strong>. Anda dapat mengedit tiket ini di panel admin.
                            </div>
                            <a href="{{ route('admin.tickets.edit', $ticket) }}"
                               class="block w-full py-3 text-center font-semibold text-[#0F1F17] bg-[#C7CBB8] hover:bg-[#b8bda8] rounded-full transition text-xs">
                                Edit Tiket Ini di Admin Panel
                            </a>
                        @endif
                    @endguest
                @endif
            </div>
        </div>
    </div>

    {{-- Rekomendasi Tiket Lainnya --}}
    @if ($otherTickets->count() > 0)
        <div class="mt-16 pt-12 border-t border-[#C7CBB8]">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-serif text-2xl font-semibold text-[#0F1F17]">Pilihan Tiket Lainnya</h3>
                    <p class="text-xs text-[#6B7F67] mt-1">Lihat juga kategori tiket umum lainnya yang tersedia.</p>
                </div>
                <a href="{{ route('tickets.index') }}" class="text-xs font-bold text-[#1E3A2E] hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach ($otherTickets as $other)
                    <a href="{{ route('tickets.show', $other) }}"
                       class="park-card p-6 flex flex-col justify-between group">
                        <div>
                            <div class="font-serif font-semibold text-[#0F1F17] text-base group-hover:text-[#1E3A2E] transition">
                                {{ $other->name }}
                            </div>
                            <p class="text-xs text-[#3D4337]/80 mt-1.5 line-clamp-2">
                                {{ $other->description }}
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-[#C7CBB8]/60 flex items-center justify-between">
                            <span class="font-extrabold text-sm text-[#1E3A2E]">
                                Rp {{ number_format($other->price, 0, ',', '.') }}
                            </span>
                            <span class="text-xs text-[#6B7F67] group-hover:text-[#1E3A2E] transition">&rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
