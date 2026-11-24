@extends('layouts.app')

@section('title', 'Katalog Paket Kunjungan Sekolah - The Nice Park Rumpin')

@section('content')
{{-- Header Banner --}}
<div class="bg-gradient-to-r from-teal-900 to-emerald-950 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-teal-800/60 text-teal-200 border border-teal-700/50 mb-3">
                🎒 Edukasi & Outbound Pelajar
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Katalog Paket Kunjungan Sekolah</h1>
            <p class="mt-2 text-sm sm:text-base text-teal-100/90 leading-relaxed">
                Rangkaian paket wisata edukatif, outbound pembentukan karakter, dan studi lingkungan yang dirancang khusus untuk rombongan sekolah (TK, SD, SMP, SMA).
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Banner Alur Pengajuan Paket Sekolah --}}
    <div class="mb-10 bg-emerald-50 border border-emerald-200/90 rounded-3xl p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-extrabold text-emerald-800 uppercase tracking-wider">Alur Pengajuan Paket Sekolah</span>
                <h3 class="text-base font-bold text-stone-900">Perhatikan Prosedur Sebelum Pemesanan</h3>
                <p class="text-xs text-stone-600 max-w-2xl leading-relaxed">
                    Pengajuan paket sekolah akan <strong>ditinjau dan disetujui oleh Administrator terlebih dahulu</strong> untuk memastikan ketersediaan instruktur dan kuota area taman. Pembayaran online baru dapat dilakukan setelah status pengajuan Anda disetujui (Approved).
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-emerald-800 bg-white px-4 py-2.5 rounded-xl border border-emerald-200 shrink-0">
                <span>🛡️ Wajib Verifikasi Admin</span>
            </div>
        </div>
    </div>

    {{-- Grid Paket Sekolah --}}
    @if ($packages->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($packages as $package)
                <div class="bg-white rounded-3xl border border-stone-200/80 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col overflow-hidden group">
                    {{-- Thumbnail Paket --}}
                    <div class="relative h-48 bg-stone-100 overflow-hidden flex items-center justify-center">
                        @if ($package->image && file_exists(public_path('images/packages/' . $package->image)))
                            <img src="{{ asset('images/packages/' . $package->image) }}"
                                 alt="{{ $package->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-teal-100 to-emerald-50 flex items-center justify-center">
                                <span class="text-6xl group-hover:scale-110 transition-transform duration-300">🎒</span>
                            </div>
                        @endif

                        @if ($package->hasDiscount())
                            <div class="absolute top-3.5 left-3.5 z-10">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-rose-600 text-white shadow-md flex items-center gap-1">
                                    <span>🔥</span>
                                    <span>HEMAT {{ $package->discount_percentage }}%</span>
                                </span>
                            </div>
                        @endif

                        <div class="absolute top-3.5 right-3.5">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/95 backdrop-blur-xs text-stone-800 shadow-sm border border-stone-200">
                                Min. {{ $package->minimum_participants }} Peserta
                            </span>
                        </div>
                    </div>

                    {{-- Isi Kartu Paket --}}
                    <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                        <div>
                            <h3 class="font-extrabold text-lg text-stone-900 group-hover:text-emerald-700 transition">
                                {{ $package->name }}
                            </h3>
                            <p class="text-xs sm:text-sm text-stone-500 mt-2 line-clamp-3 leading-relaxed">
                                {{ $package->description }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-stone-100 flex items-end justify-between">
                            <div>
                                @if ($package->hasDiscount())
                                    <span class="text-[10px] font-bold text-rose-600 uppercase tracking-wider block">Tarif Promo Rombongan</span>
                                    <div class="flex items-baseline gap-1.5 flex-wrap">
                                        <span class="text-xs line-through text-stone-400 font-bold">
                                            Rp {{ number_format($package->original_price_per_person, 0, ',', '.') }}
                                        </span>
                                        <span class="text-xl font-black text-rose-600">
                                            Rp {{ number_format($package->price_per_person, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[11px] text-stone-400">/siswa</span>
                                    </div>
                                    <span class="text-[10px] font-semibold text-emerald-700 block mt-0.5">
                                        Hemat Rp {{ number_format($package->savings_per_person, 0, ',', '.') }}/siswa
                                    </span>
                                @else
                                    <span class="text-[11px] font-medium text-stone-400 uppercase tracking-wider block">Harga per Peserta</span>
                                    <span class="text-xl font-black text-emerald-700">
                                        Rp {{ number_format($package->price_per_person, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[11px] text-stone-400">/orang</span>
                                @endif
                            </div>

                            <a href="{{ route('school-packages.show', $package) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold bg-emerald-600 text-white hover:bg-emerald-700 active:bg-emerald-800 shadow-xs shadow-emerald-200 transition">
                                <span>Lihat Rincian</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($packages->hasPages())
            <div class="mt-10">
                {{ $packages->links() }}
            </div>
        @endif
    @else
        <div class="bg-white rounded-3xl border border-stone-200 p-12 text-center max-w-lg mx-auto">
            <span class="text-5xl block mb-3">🏫</span>
            <h3 class="text-base font-bold text-stone-800">Paket Sekolah Belum Tersedia</h3>
            <p class="text-xs text-stone-500 mt-1">Saat ini belum ada paket kunjungan sekolah yang dipublikasikan.</p>
        </div>
    @endif
</div>
@endsection
