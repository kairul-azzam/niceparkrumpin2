@extends('layouts.app')

@section('title', 'Katalog Tiket Masuk Umum - The Nice Park Rumpin')

@section('content')
{{-- Header Banner (Selaras dengan Landing Page) --}}
<section class="relative isolate overflow-hidden bg-[#2E7D32] pt-12 pb-20 text-white sm:pt-14 sm:pb-24">
    <img src="{{ asset('images/ticket-catalog-hero.png') }}"
         alt="Wahana playland dan tiket masuk The Nice Park"
         class="absolute inset-0 -z-20 h-full w-full object-cover object-center opacity-45">
    <div class="absolute inset-0 -z-10 bg-[linear-gradient(100deg,rgba(23,51,31,0.92)_0%,rgba(46,125,50,0.82)_55%,rgba(23,51,31,0.55)_100%)]"></div>

    {{-- Aksen Matahari Kuning di Pojok --}}
    <div class="pointer-events-none absolute -right-20 -top-20 -z-10 h-64 w-64 rounded-full bg-[#FFC72C]/25 blur-2xl" aria-hidden="true"></div>

    <div class="park-shell relative z-10">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-[#FFC72C] px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider text-[#17331F] shadow-[0_3px_0_#C99600]">
                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                Tiket Resmi &amp; Praktis
            </span>
            <h1 class="park-display mt-4 text-4xl font-extrabold tracking-tight text-white sm:text-5xl">
                Katalog Tiket Masuk Umum
            </h1>
            <p class="mt-3 text-sm leading-7 text-[#E8F5E2] sm:text-base">
                Pilih tiket rekreasi sesuai kategori pengunjung. Pesan secara online dan langsung dapatkan e-ticket QR Code tanpa antre di loket!
            </p>
        </div>
    </div>

    {{-- Lengkungan Bukit ke Kanvas Daun --}}
    <svg class="hero-hill" viewBox="0 0 1440 84" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 84V46C170 8 330 8 520 40S900 84 1100 52 1340 12 1440 30V84Z" fill="#F2F9EE"/>
    </svg>
</section>

<div class="park-shell py-10 sm:py-12">
    {{-- Grid Tiket (Gaya Karcis / Ticket Stub Landing Page) --}}
    @if ($tickets->count() > 0)
        <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($tickets as $ticket)
                <article class="park-card group relative flex flex-col overflow-hidden transition-all duration-200 hover:-translate-y-1">
                    {{-- Thumbnail Tiket --}}
                    <div class="relative aspect-[4/3] overflow-hidden bg-[linear-gradient(135deg,#F25C54,#F7A531,#FFD93D,#4CBF5B,#3FA7F5)]">
                        @if ($ticket->image && file_exists(public_path('images/tickets/' . $ticket->image)))
                            <img src="{{ asset('images/tickets/' . $ticket->image) }}"
                                 alt="{{ $ticket->name }}"
                                 style="object-position: {{ $ticket->image_position ?? '50% 50%' }};"
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-white">
                                <svg class="h-16 w-16 opacity-90 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                </svg>
                            </div>
                        @endif

                        {{-- Stiker Promo HEMAT (Kiri Atas) --}}
                        @if ($ticket->hasDiscount())
                            <div class="absolute left-3.5 top-3.5 z-10">
                                <span class="inline-flex -rotate-3 items-center gap-1.5 rounded-xl border-2 border-white bg-gradient-to-br from-[#F25C54] via-[#EE4B43] to-[#F7A531] px-3 py-1.5 font-serif text-xs font-extrabold tracking-wide text-white shadow-[0_4px_0_rgba(23,51,31,0.3)]">
                                    <svg class="h-3.5 w-3.5 text-[#FFC72C]" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>HEMAT {{ $ticket->discount_percentage }}%</span>
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Garis Sobekan Karcis + Lekukan Kiri Kanan --}}
                    <div class="relative flex items-center justify-between border-t-[3px] border-dashed border-[#CFE6BD]">
                        <span class="absolute -left-3.5 -top-3.5 h-6 w-6 rounded-full border-r-2 border-[#CFE6BD] bg-[#F2F9EE]"></span>
                        <span class="absolute -right-3.5 -top-3.5 h-6 w-6 rounded-full border-l-2 border-[#CFE6BD] bg-[#F2F9EE]"></span>
                    </div>

                    {{-- Isi Kartu Tiket --}}
                    <div class="flex flex-grow flex-col justify-between gap-4 p-6">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-block rounded-full bg-[#FFC72C] px-3 py-0.5 text-[11px] font-extrabold text-[#17331F]">
                                    Tiket Umum
                                </span>
                                @if ($ticket->stock > 10)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#CFE6BD] bg-[#F2F9EE] px-2.5 py-0.5 text-[11px] font-bold text-[#17331F]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#2E7D32]"></span>
                                        Tersedia ({{ number_format($ticket->stock) }})
                                    </span>
                                @elseif ($ticket->stock > 0)
                                    <span class="inline-flex items-center rounded-full bg-[#FFF4CC] px-2.5 py-0.5 text-[11px] font-extrabold text-[#7A4A00]">
                                        Sisa {{ $ticket->stock }} tiket
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-[#17331F] px-2.5 py-0.5 text-[11px] font-bold text-white">
                                        Habis
                                    </span>
                                @endif
                            </div>
                            <h3 class="mt-2.5 font-serif text-xl font-extrabold leading-snug text-[#17331F] transition group-hover:text-[#2E7D32]">
                                {{ $ticket->name }}
                            </h3>
                            <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-[#2C4A31] sm:text-sm">
                                {{ $ticket->description }}
                            </p>
                        </div>

                        <div class="flex flex-col gap-3.5 border-t border-[#CFE6BD] pt-4">
                            <div>
                                @if ($ticket->hasDiscount())
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#2E7D32]">Harga Promo</span>
                                        <span class="inline-flex items-center gap-1 rounded-full border border-[#FFC72C] bg-[#FFF4CC] px-2.5 py-0.5 text-[11px] font-extrabold text-[#7A4A00]">
                                            <svg class="h-3 w-3 text-[#F25C54]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            Hemat Rp {{ number_format($ticket->savings_amount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="mt-1 flex flex-wrap items-baseline gap-2">
                                        <span class="font-serif text-2xl font-extrabold text-[#2E7D32]">
                                            Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-xs font-semibold text-[#5F8F5A] line-through">
                                            Rp {{ number_format($ticket->original_price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-xs font-semibold text-[#5F8F5A]">/orang</span>
                                    </div>
                                @else
                                    <span class="block text-[10px] font-extrabold uppercase tracking-wider text-[#5F8F5A]">Harga Tiket</span>
                                    <div class="mt-1 flex items-baseline gap-1.5">
                                        <span class="font-serif text-2xl font-extrabold text-[#2E7D32]">
                                            Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-xs font-semibold text-[#5F8F5A]">/orang</span>
                                    </div>
                                @endif
                            </div>

                            <a href="{{ route('tickets.show', $ticket) }}"
                               class="inline-flex w-full items-center justify-center gap-2 rounded-full px-5 py-3 text-sm font-extrabold transition {{ $ticket->stock > 0 ? 'bg-[#17331F] text-white shadow-[0_4px_0_#0B1A0F] hover:bg-[#2E7D32] active:translate-y-0.5 active:shadow-none' : 'cursor-not-allowed bg-[#D8EDC6] text-[#5F8F5A]' }}">
                                <span>{{ $ticket->stock > 0 ? 'Pilih Tiket' : 'Stok Habis' }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($tickets->hasPages())
            <div class="mt-10">
                {{ $tickets->links() }}
            </div>
        @endif
    @else
        <div class="park-card mx-auto max-w-lg p-12 text-center">
            <h3 class="font-serif text-xl font-extrabold text-[#17331F]">Katalog Tiket Belum Tersedia</h3>
            <p class="mt-2 text-xs text-[#5F8F5A]">Saat ini belum ada tiket umum yang dipublikasikan. Silakan cek kembali nanti.</p>
        </div>
    @endif

    {{-- Info Ketentuan Kunjungan (Selaras dengan "Cara pesan" di Landing Page) --}}
    <div class="mt-16 rounded-[26px] border-2 border-[#CFE6BD] bg-white p-6 shadow-[0_6px_0_rgba(46,125,50,.10)] sm:p-8">
        <h3 class="font-serif text-2xl font-extrabold text-[#17331F]">
            Informasi &amp; Ketentuan Pembelian Tiket Umum
        </h3>
        <div class="mt-6 grid grid-cols-1 gap-6 text-xs leading-relaxed text-[#2C4A31] md:grid-cols-3">
            <div class="flex items-start gap-3.5">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#FFC72C] font-serif text-lg font-extrabold text-[#17331F]">1</span>
                <div>
                    <span class="block text-sm font-extrabold text-[#17331F]">Tanggal Kunjungan Fleksibel</span>
                    <p class="mt-1">Pengunjung dapat menentukan tanggal kunjungan yang diinginkan mulai dari hari esok hingga 3 bulan ke depan.</p>
                </div>
            </div>
            <div class="flex items-start gap-3.5">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#2E7D32] font-serif text-lg font-extrabold text-white">2</span>
                <div>
                    <span class="block text-sm font-extrabold text-[#17331F]">Pembayaran Instan Aman</span>
                    <p class="mt-1">Pembayaran diproses melalui payment gateway Midtrans dengan berbagai metode Virtual Account, QRIS, atau kartu kredit.</p>
                </div>
            </div>
            <div class="flex items-start gap-3.5">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#8FD3F4] font-serif text-lg font-extrabold text-[#17331F]">3</span>
                <div>
                    <span class="block text-sm font-extrabold text-[#17331F]">Penerbitan E-Ticket QR Code</span>
                    <p class="mt-1">E-ticket langsung terbit otomatis setelah pembayaran sukses. Cukup tunjukkan kode QR e-ticket saat tiba di gerbang.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
