@extends('layouts.app')

@section('title', 'Katalog Paket Kunjungan Sekolah - The Nice Park Rumpin')

@section('content')
{{-- Header Banner (Selaras dengan Landing Page) --}}
<section class="relative isolate overflow-hidden bg-[#2E7D32] pt-12 pb-20 text-white sm:pt-14 sm:pb-24">
    <img src="{{ asset('images/school-packages-hero.png') }}"
         alt="Wahana playland untuk kunjungan paket sekolah"
         class="absolute inset-0 -z-20 h-full w-full object-cover object-center opacity-45">
    <div class="absolute inset-0 -z-10 bg-[linear-gradient(100deg,rgba(23,51,31,0.92)_0%,rgba(46,125,50,0.82)_55%,rgba(23,51,31,0.55)_100%)]"></div>

    {{-- Aksen Langit Biru di Pojok --}}
    <div class="pointer-events-none absolute -right-20 -top-20 -z-10 h-64 w-64 rounded-full bg-[#8FD3F4]/25 blur-2xl" aria-hidden="true"></div>

    <div class="park-shell relative z-10">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-[#8FD3F4] px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider text-[#17331F] shadow-[0_3px_0_#4DA6D1]">
                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z"/></svg>
                Edukasi &amp; Outbound Pelajar
            </span>
            <h1 class="park-display mt-4 text-4xl font-extrabold tracking-tight text-white sm:text-5xl">
                Paket Kunjungan Sekolah
            </h1>
            <p class="mt-3 text-sm leading-7 text-[#E8F5E2] sm:text-base">
                Rangkaian paket wisata edukatif, outbound pembentukan karakter, dan studi lingkungan khusus rombongan sekolah (TK, SD, SMP, SMA).
            </p>
        </div>
    </div>

    {{-- Lengkungan Bukit ke Kanvas Daun --}}
    <svg class="hero-hill" viewBox="0 0 1440 84" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 84V46C170 8 330 8 520 40S900 84 1100 52 1340 12 1440 30V84Z" fill="#F2F9EE"/>
    </svg>
</section>

<div class="park-shell py-10 sm:py-12">
    {{-- Banner Alur Pengajuan Paket Sekolah (Gaya Papan Info Cerah) --}}
    <div class="mb-10 rounded-[24px] border-2 border-[#CFE6BD] bg-white p-6 shadow-[0_6px_0_rgba(46,125,50,.10)] sm:p-7">
        <div class="flex flex-col items-start justify-between gap-4 md:flex-row md:items-center">
            <div class="space-y-1.5">
                <span class="inline-block rounded-full bg-[#FFC72C] px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-[#17331F]">
                    Alur Pengajuan Paket Sekolah
                </span>
                <h3 class="font-serif text-xl font-extrabold text-[#17331F]">Perhatikan Prosedur Sebelum Pemesanan</h3>
                <p class="max-w-2xl text-xs leading-relaxed text-[#2C4A31] sm:text-sm">
                    Pengajuan paket sekolah akan <strong>ditinjau dan disetujui oleh Administrator terlebih dahulu</strong> untuk memastikan ketersediaan instruktur dan kuota area taman. Pembayaran online dapat dilakukan setelah status pengajuan disetujui (Approved).
                </p>
            </div>
            <div class="inline-flex shrink-0 items-center gap-2 rounded-full border-2 border-[#17331F] bg-[#8FD3F4] px-4 py-2 text-xs font-extrabold text-[#17331F] shadow-[0_3px_0_#17331F]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Wajib Verifikasi Admin</span>
            </div>
        </div>
    </div>

    {{-- Grid Paket Sekolah (Gaya Karcis / Ticket Stub Landing Page) --}}
    @if ($packages->count() > 0)
        <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($packages as $package)
                <article class="park-card group relative flex flex-col overflow-hidden transition-all duration-200 hover:-translate-y-1">
                    {{-- Thumbnail Paket --}}
                    <div class="relative aspect-[4/3] overflow-hidden bg-[linear-gradient(135deg,#3FA7F5,#4CBF5B,#FFD93D)]">
                        @if ($package->image && file_exists(public_path('images/packages/' . $package->image)))
                            <img src="{{ asset('images/packages/' . $package->image) }}"
                                 alt="{{ $package->name }}"
                                 style="object-position: {{ $package->image_position ?? '50% 50%' }};"
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-[linear-gradient(145deg,#2E7D32,#17331F)] text-[#D8EDC6]">
                                <svg class="h-16 w-16 opacity-90 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        @endif

                        {{-- Stiker Promo HEMAT (Kiri Atas) --}}
                        @if ($package->hasDiscount())
                            <div class="absolute left-3.5 top-3.5 z-10">
                                <span class="inline-flex -rotate-3 items-center gap-1.5 rounded-xl border-2 border-white bg-gradient-to-br from-[#F25C54] via-[#EE4B43] to-[#F7A531] px-3 py-1.5 font-serif text-xs font-extrabold tracking-wide text-white shadow-[0_4px_0_rgba(23,51,31,0.3)]">
                                    <svg class="h-3.5 w-3.5 text-[#FFC72C]" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>HEMAT {{ $package->discount_percentage }}%</span>
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Garis Sobekan Karcis + Lekukan Kiri Kanan --}}
                    <div class="relative flex items-center justify-between border-t-[3px] border-dashed border-[#CFE6BD]">
                        <span class="absolute -left-3.5 -top-3.5 h-6 w-6 rounded-full border-r-2 border-[#CFE6BD] bg-[#F2F9EE]"></span>
                        <span class="absolute -right-3.5 -top-3.5 h-6 w-6 rounded-full border-l-2 border-[#CFE6BD] bg-[#F2F9EE]"></span>
                    </div>

                    {{-- Isi Kartu Paket --}}
                    <div class="flex flex-grow flex-col justify-between gap-4 p-6">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-block rounded-full bg-[#8FD3F4] px-3 py-0.5 text-[11px] font-extrabold text-[#17331F]">
                                    Paket Sekolah
                                </span>
                                <span class="inline-flex items-center rounded-full border border-[#CFE6BD] bg-[#F2F9EE] px-2.5 py-0.5 text-[11px] font-bold text-[#17331F]">
                                    Min. {{ $package->minimum_participants }} Peserta
                                </span>
                            </div>
                            <h3 class="mt-2.5 font-serif text-xl font-extrabold leading-snug text-[#17331F] transition group-hover:text-[#2E7D32]">
                                {{ $package->name }}
                            </h3>
                            <p class="mt-1.5 line-clamp-3 text-xs leading-relaxed text-[#2C4A31] sm:text-sm">
                                {{ $package->description }}
                            </p>
                        </div>

                        <div class="flex flex-col gap-3.5 border-t border-[#CFE6BD] pt-4">
                            <div>
                                @if ($package->hasDiscount())
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#2E7D32]">Tarif Promo Rombongan</span>
                                        <span class="inline-flex items-center gap-1 rounded-full border border-[#FFC72C] bg-[#FFF4CC] px-2.5 py-0.5 text-[11px] font-extrabold text-[#7A4A00]">
                                            <svg class="h-3 w-3 text-[#F25C54]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            Hemat Rp {{ number_format($package->savings_per_person, 0, ',', '.') }}/siswa
                                        </span>
                                    </div>
                                    <div class="mt-1 flex flex-wrap items-baseline gap-2">
                                        <span class="font-serif text-2xl font-extrabold text-[#2E7D32]">
                                            Rp {{ number_format($package->price_per_person, 0, ',', '.') }}
                                        </span>
                                        <span class="text-xs font-semibold text-[#5F8F5A] line-through">
                                            Rp {{ number_format($package->original_price_per_person, 0, ',', '.') }}
                                        </span>
                                        <span class="text-xs font-semibold text-[#5F8F5A]">/siswa</span>
                                    </div>
                                @else
                                    <span class="block text-[10px] font-extrabold uppercase tracking-wider text-[#5F8F5A]">Harga per Peserta</span>
                                    <div class="mt-1 flex items-baseline gap-1.5">
                                        <span class="font-serif text-2xl font-extrabold text-[#2E7D32]">
                                            Rp {{ number_format($package->price_per_person, 0, ',', '.') }}
                                        </span>
                                        <span class="text-xs font-semibold text-[#5F8F5A]">/orang</span>
                                    </div>
                                @endif
                            </div>

                            <a href="{{ route('school-packages.show', $package) }}"
                               class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#17331F] px-5 py-3 text-sm font-extrabold text-white shadow-[0_4px_0_#0B1A0F] transition hover:bg-[#2E7D32] active:translate-y-0.5 active:shadow-none">
                                <span>Lihat Rincian</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($packages->hasPages())
            <div class="mt-10">
                {{ $packages->links() }}
            </div>
        @endif
    @else
        <div class="park-card mx-auto max-w-lg p-12 text-center">
            <h3 class="font-serif text-xl font-extrabold text-[#17331F]">Paket Sekolah Belum Tersedia</h3>
            <p class="mt-2 text-xs text-[#5F8F5A]">Saat ini belum ada paket kunjungan sekolah yang dipublikasikan.</p>
        </div>
    @endif
</div>
@endsection
