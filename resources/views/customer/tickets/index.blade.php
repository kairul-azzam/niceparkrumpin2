@extends('layouts.app')

@section('title', 'Katalog Tiket Masuk Umum - The Nice Park Rumpin')

@section('content')
{{-- Header Banner --}}
<div class="bg-gradient-to-r from-emerald-800 to-teal-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-700/60 text-emerald-200 border border-emerald-600/50 mb-3">
                🎟️ Tiket Resmi & Praktis
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Katalog Tiket Masuk Umum</h1>
            <p class="mt-2 text-sm sm:text-base text-emerald-100/90 leading-relaxed">
                Pilih tiket rekreasi sesuai kategori pengunjung. Pesan secara online untuk mendapatkan e-ticket langsung tanpa antre di loket pintu masuk.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Grid Tiket --}}
    @if ($tickets->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($tickets as $ticket)
                <div class="bg-white rounded-3xl border border-stone-200/80 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col overflow-hidden group">
                    {{-- Thumbnail Tiket --}}
                    <div class="relative h-48 bg-stone-100 overflow-hidden flex items-center justify-center">
                        @if ($ticket->image && file_exists(public_path('images/tickets/' . $ticket->image)))
                            <img src="{{ asset('images/tickets/' . $ticket->image) }}"
                                 alt="{{ $ticket->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-emerald-100 to-teal-50 flex items-center justify-center">
                                <span class="text-6xl group-hover:scale-110 transition-transform duration-300">🎟️</span>
                            </div>
                        @endif

                        {{-- Badge Diskon Promo (Kiri Atas) --}}
                        @if ($ticket->hasDiscount())
                            <div class="absolute top-3.5 left-3.5 z-10">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-rose-600 text-white shadow-md flex items-center gap-1">
                                    <span>🔥</span>
                                    <span>HEMAT {{ $ticket->discount_percentage }}%</span>
                                </span>
                            </div>
                        @endif

                        {{-- Badge Ketersediaan Stok --}}
                        <div class="absolute top-3.5 right-3.5">
                            @if ($ticket->stock > 10)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/95 backdrop-blur-xs text-emerald-800 shadow-sm border border-emerald-200">
                                    Tersedia ({{ number_format($ticket->stock) }})
                                </span>
                            @elseif ($ticket->stock > 0)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-500 text-white shadow-sm">
                                    Sisa {{ $ticket->stock }} tiket!
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-rose-600 text-white shadow-sm">
                                    Habis
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Isi Kartu Tiket --}}
                    <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                        <div>
                            <h3 class="font-extrabold text-lg text-stone-900 group-hover:text-emerald-700 transition">
                                {{ $ticket->name }}
                            </h3>
                            <p class="text-xs sm:text-sm text-stone-500 mt-2 line-clamp-3 leading-relaxed">
                                {{ $ticket->description }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-stone-100 flex items-end justify-between">
                            <div>
                                @if ($ticket->hasDiscount())
                                    <span class="text-[10px] font-bold text-rose-600 uppercase tracking-wider block">Harga Promo</span>
                                    <div class="flex items-baseline gap-1.5 flex-wrap">
                                        <span class="text-xs line-through text-stone-400 font-bold">
                                            Rp {{ number_format($ticket->original_price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-xl font-black text-rose-600">
                                            Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[11px] text-stone-400">/orang</span>
                                    </div>
                                    <span class="text-[10px] font-semibold text-emerald-700 block mt-0.5">
                                        Hemat Rp {{ number_format($ticket->savings_amount, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-[11px] font-medium text-stone-400 uppercase tracking-wider block">Harga Tiket</span>
                                    <span class="text-xl font-black text-emerald-700">
                                        Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[11px] text-stone-400">/orang</span>
                                @endif
                            </div>

                            <a href="{{ route('tickets.show', $ticket) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-xs {{ $ticket->stock > 0 ? 'bg-emerald-600 text-white hover:bg-emerald-700 shadow-emerald-200' : 'bg-stone-200 text-stone-500 cursor-not-allowed' }}">
                                <span>{{ $ticket->stock > 0 ? 'Lihat Detail' : 'Stok Habis' }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($tickets->hasPages())
            <div class="mt-10">
                {{ $tickets->links() }}
            </div>
        @endif
    @else
        <div class="bg-white rounded-3xl border border-stone-200 p-12 text-center max-w-lg mx-auto">
            <span class="text-5xl block mb-3">🎫</span>
            <h3 class="text-base font-bold text-stone-800">Katalog Tiket Belum Tersedia</h3>
            <p class="text-xs text-stone-500 mt-1">Saat ini belum ada tiket umum yang dipublikasikan. Silakan cek kembali nanti.</p>
        </div>
    @endif

    {{-- Info Ketentuan Kunjungan --}}
    <div class="mt-16 bg-stone-100/80 rounded-3xl p-6 sm:p-8 border border-stone-200/80">
        <h3 class="font-extrabold text-base text-stone-900 flex items-center gap-2">
            <span>ℹ️</span> Informasi & Ketentuan Pembelian Tiket Umum
        </h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-stone-600 leading-relaxed">
            <div class="space-y-1">
                <span class="font-bold text-stone-800 block">1. Tanggal Kunjungan Fleksibel</span>
                <p>Pengunjung dapat menentukan tanggal kunjungan yang diinginkan mulai dari hari esok hingga 3 bulan ke depan.</p>
            </div>
            <div class="space-y-1">
                <span class="font-bold text-stone-800 block">2. Pembayaran Instan Aman</span>
                <p>Pembayaran diproses melalui payment gateway Midtrans dengan berbagai metode transfer bank (Virtual Account), QRIS, atau kartu kredit.</p>
            </div>
            <div class="space-y-1">
                <span class="font-bold text-stone-800 block">3. Penerbitan E-Ticket Digital</span>
                <p>E-ticket langsung terbit otomatis setelah pembayaran sukses diverifikasi oleh sistem. Cukup tunjukkan kode QR e-ticket saat tiba di gerbang.</p>
            </div>
        </div>
    </div>
</div>
@endsection
