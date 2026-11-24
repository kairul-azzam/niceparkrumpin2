@extends('layouts.app')

@section('title', $ticket->name . ' - Detail Tiket The Nice Park Rumpin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-stone-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
        <span>/</span>
        <a href="{{ route('tickets.index') }}" class="hover:text-emerald-700">Katalog Tiket</a>
        <span>/</span>
        <span class="text-stone-900 font-semibold truncate">{{ $ticket->name }}</span>
    </nav>

    {{-- Detail Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Kolom Kiri: Foto Tiket & Deskripsi --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Foto Utama --}}
            <div class="h-72 sm:h-96 rounded-3xl bg-stone-100 border border-stone-200/80 overflow-hidden flex items-center justify-center relative shadow-xs">
                @if ($ticket->image && file_exists(public_path('images/tickets/' . $ticket->image)))
                    <img src="{{ asset('images/tickets/' . $ticket->image) }}"
                         alt="{{ $ticket->name }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-emerald-100 to-teal-50 flex items-center justify-center">
                        <span class="text-8xl">🎟️</span>
                    </div>
                @endif

                @if ($ticket->hasDiscount())
                    <div class="absolute top-4 left-4 z-10">
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-rose-600 text-white shadow-md flex items-center gap-1.5">
                            <span>🔥</span>
                            <span>PROMO HEMAT {{ $ticket->discount_percentage }}%</span>
                        </span>
                    </div>
                @endif

                <div class="absolute top-4 right-4">
                    @if ($ticket->stock > 0)
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-600 text-white shadow-md">
                            Tersedia: {{ number_format($ticket->stock) }} tiket
                        </span>
                    @else
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-600 text-white shadow-md">
                            Stok Habis
                        </span>
                    @endif
                </div>
            </div>

            {{-- Deskripsi Tiket --}}
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200/80 shadow-xs space-y-4">
                <h2 class="text-xl font-black text-stone-900 tracking-tight">Deskripsi & Fasilitas Tiket</h2>
                <div class="text-sm text-stone-600 leading-relaxed whitespace-pre-line">
                    {{ $ticket->description }}
                </div>

                <div class="pt-6 border-t border-stone-100">
                    <h3 class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-3">Ketentuan Tiket:</h3>
                    <ul class="space-y-2 text-xs text-stone-600">
                        <li class="flex items-center gap-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span>Berlaku hanya pada tanggal kunjungan yang dipilih saat pemesanan.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span>Satu e-ticket dapat digunakan untuk jumlah tiket yang dipesan dalam satu invoice.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span>Wajib menunjukkan kode tiket atau cetak fisik e-ticket pada petugas di gerbang masuk.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span>Tiket yang sudah dibayar tidak dapat dibatalkan atau dipindahtangankan.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Card Aksi Pemesanan (Sticky) --}}
        <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-24">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-md space-y-6">
                <div>
                    <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200 inline-block mb-2">
                        Tiket Reguler Resmi
                    </span>
                    <h1 class="text-2xl font-black text-stone-900 tracking-tight">
                        {{ $ticket->name }}
                    </h1>
                </div>

                {{-- Harga & Diskon --}}
                @if ($ticket->hasDiscount())
                    <div class="p-5 rounded-2xl bg-gradient-to-br from-rose-50 to-orange-50/50 border border-rose-200 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-rose-700 uppercase tracking-wider flex items-center gap-1">
                                <span>⚡</span>
                                <span>Tarif Promo Terbatas</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-black bg-rose-600 text-white shadow-xs">
                                HEMAT {{ $ticket->discount_percentage }}%
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between pt-1">
                            <span class="text-xs text-stone-500">Harga Normal:</span>
                            <span class="text-sm line-through text-stone-400 font-bold">
                                Rp {{ number_format($ticket->original_price, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between pt-1.5 border-t border-rose-200/60">
                            <span class="text-xs font-bold text-stone-800">Tarif Sekarang:</span>
                            <div class="text-right">
                                <span class="text-2xl sm:text-3xl font-black text-rose-600">
                                    Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-stone-400">/orang</span>
                            </div>
                        </div>
                        <div class="text-right text-[11px] text-emerald-700 font-bold pt-0.5">
                            ✨ Anda hemat Rp {{ number_format($ticket->savings_amount, 0, ',', '.') }} per tiket
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/70 flex items-baseline justify-between">
                        <span class="text-xs font-semibold text-stone-500 uppercase">Tarif Masuk</span>
                        <div class="text-right">
                            <span class="text-2xl sm:text-3xl font-black text-emerald-700">
                                Rp {{ number_format($ticket->price, 0, ',', '.') }}
                            </span>
                            <span class="text-xs text-stone-400">/orang</span>
                        </div>
                    </div>
                @endif

                {{-- Status Tindakan Pemesanan --}}
                @if ($ticket->stock <= 0)
                    {{-- Kondisi Stok Habis --}}
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs text-center font-medium">
                        Mohon maaf, persediaan stok tiket untuk kategori ini saat ini sedang habis.
                    </div>
                @else
                    {{-- Kondisi Ada Stok --}}
                    @guest
                        <div class="space-y-3">
                            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs">
                                <strong>Ingin memesan tiket ini?</strong><br>
                                Silakan masuk ke akun pengunjung atau daftar akun baru terlebih dahulu untuk melanjutkan pemesanan.
                            </div>
                            <a href="{{ route('login') }}"
                               class="block w-full py-3.5 text-center font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-md shadow-emerald-200 transition text-sm">
                                Masuk untuk Memesan
                            </a>
                            <a href="{{ route('register') }}"
                               class="block w-full py-2.5 text-center font-semibold text-emerald-700 hover:bg-emerald-50 rounded-xl transition text-xs">
                                Belum punya akun? Daftar gratis
                            </a>
                        </div>
                    @else
                        {{-- User Sudah Login --}}
                        @if (Auth::user()->isCustomer())
                            <div class="space-y-4">
                                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs">
                                    <div class="font-bold mb-1">Siap berkunjung ke The Nice Park?</div>
                                    Tentukan tanggal kunjungan dan jumlah tiket yang Anda butuhkan pada formulir pemesanan.
                                </div>

                                {{-- Link ke Pemesanan --}}
                                <a href="{{ route('customer.orders.create', ['ticket_id' => $ticket->id]) }}"
                                   class="block w-full py-3.5 text-center font-bold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-xl shadow-md shadow-emerald-200 transition text-sm">
                                    🎟️ Lanjut Pesan Tiket Ini
                                </a>
                            </div>
                        @else
                            {{-- Admin View --}}
                            <div class="p-4 rounded-2xl bg-stone-100 border border-stone-200 text-stone-700 text-xs">
                                Anda login sebagai <strong>Administrator</strong>. Anda dapat mengedit tiket ini di panel admin.
                            </div>
                            <a href="{{ route('admin.tickets.edit', $ticket) }}"
                               class="block w-full py-3 text-center font-semibold text-stone-800 bg-stone-200 hover:bg-stone-300 rounded-xl transition text-xs">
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
        <div class="mt-16 pt-12 border-t border-stone-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-xl font-extrabold text-stone-900">Pilihan Tiket Lainnya</h3>
                    <p class="text-xs text-stone-500">Lihat juga kategori tiket umum lainnya yang tersedia.</p>
                </div>
                <a href="{{ route('tickets.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach ($otherTickets as $other)
                    <a href="{{ route('tickets.show', $other) }}"
                       class="bg-white p-5 rounded-2xl border border-stone-200/80 shadow-xs hover:shadow-md transition flex flex-col justify-between group">
                        <div>
                            <div class="font-bold text-stone-900 text-sm group-hover:text-emerald-700 transition">
                                {{ $other->name }}
                            </div>
                            <p class="text-xs text-stone-500 mt-1 line-clamp-2">
                                {{ $other->description }}
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between">
                            <span class="font-black text-sm text-emerald-700">
                                Rp {{ number_format($other->price, 0, ',', '.') }}
                            </span>
                            <span class="text-xs text-stone-400 group-hover:text-emerald-600 transition">&rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
