@extends('layouts.app')

@section('title', 'Beranda - The Nice Park Rumpin')

@section('content')
{{-- Hero Section --}}
<section class="relative bg-gradient-to-b from-emerald-900 via-emerald-800 to-emerald-950 text-white overflow-hidden py-16 sm:py-24">
    {{-- Decorative Background Elements --}}
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-emerald-500 rounded-full blur-3xl opacity-20"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-800/80 border border-emerald-700/60 text-xs font-semibold text-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Wisata Alam & Edukasi Terbaik di Rumpin, Bogor
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight text-white">
                    Pesan Tiket & Rencanakan Kunjungan Sekolah Anda.
                </h1>

                <p class="text-base sm:text-lg text-emerald-100 max-w-2xl leading-relaxed font-normal">
                    Nikmati keindahan panorama alam, beragam wahana bermain ramah keluarga, serta fasilitas edukasi terlengkap. Beli tiket umum langsung atau ajukan paket rombongan sekolah secara online dengan mudah.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="{{ route('tickets.index') }}"
                       class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-bold text-emerald-950 bg-emerald-300 hover:bg-emerald-200 shadow-lg shadow-emerald-900/30 transition text-sm">
                        🎟️ Pesan Tiket Umum
                    </a>
                    <a href="{{ route('school-packages.index') }}"
                       class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-semibold text-white bg-emerald-800/80 hover:bg-emerald-700/80 border border-emerald-600/40 transition text-sm">
                        🎒 Ajukan Paket Sekolah
                    </a>
                </div>

                {{-- Key Selling Points --}}
                <div class="pt-6 grid grid-cols-3 gap-4 border-t border-emerald-700/50 text-emerald-200 text-xs">
                    <div>
                        <div class="text-lg font-bold text-white">100% Online</div>
                        <div class="text-emerald-300">Tanpa antre di loket</div>
                    </div>
                    <div>
                        <div class="text-lg font-bold text-white">Midtrans Snap</div>
                        <div class="text-emerald-300">Bayar instan aman</div>
                    </div>
                    <div>
                        <div class="text-lg font-bold text-white">E-Ticket</div>
                        <div class="text-emerald-300">Langsung scan di pintu</div>
                    </div>
                </div>
            </div>

            {{-- Hero Visual Card --}}
            <div class="lg:col-span-5">
                <div class="bg-white/10 backdrop-blur-md rounded-3xl p-6 border border-white/15 shadow-2xl text-stone-900">
                    <div class="bg-white rounded-2xl p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Tiket Populer Hari Ini</span>
                            <span class="text-xs font-semibold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full">Tersedia</span>
                        </div>

                        <div class="space-y-3">
                            @forelse ($featuredTickets as $item)
                                <a href="{{ route('tickets.show', $item) }}" class="p-3 rounded-xl bg-stone-50 hover:bg-emerald-50/60 border border-stone-200/60 transition flex items-center justify-between group">
                                    <div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider">Tiket Umum</span>
                                            @if ($item->hasDiscount())
                                                <span class="px-1.5 py-0.2 rounded bg-rose-500 text-white text-[9px] font-black">-{{ $item->discount_percentage }}%</span>
                                            @endif
                                        </div>
                                        <h4 class="font-bold text-sm text-stone-900 group-hover:text-emerald-800">{{ $item->name }}</h4>
                                        <p class="text-xs text-stone-500 line-clamp-1">{{ $item->description }}</p>
                                    </div>
                                    <div class="text-right shrink-0 ml-3">
                                        @if ($item->hasDiscount())
                                            <div class="text-[10px] line-through text-stone-400 font-semibold">Rp {{ number_format($item->original_price, 0, ',', '.') }}</div>
                                            <div class="font-extrabold text-sm text-rose-600">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                                        @else
                                            <div class="font-extrabold text-sm text-emerald-700">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                                        @endif
                                        <div class="text-[10px] text-stone-400">/orang</div>
                                    </div>
                                </a>
                            @empty
                                <div class="text-xs text-stone-400 text-center py-2">Belum ada tiket umum aktif</div>
                            @endforelse

                            @foreach ($featuredPackages as $pkg)
                                <a href="{{ route('school-packages.show', $pkg) }}" class="p-3 rounded-xl bg-teal-50/50 hover:bg-teal-50 border border-teal-200/60 transition flex items-center justify-between group">
                                    <div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-[10px] font-bold text-teal-800 uppercase tracking-wider">Paket Sekolah</span>
                                            @if ($pkg->hasDiscount())
                                                <span class="px-1.5 py-0.2 rounded bg-rose-500 text-white text-[9px] font-black">-{{ $pkg->discount_percentage }}%</span>
                                            @endif
                                        </div>
                                        <h4 class="font-bold text-sm text-stone-900 group-hover:text-teal-900">{{ $pkg->name }}</h4>
                                        <p class="text-xs text-stone-500 line-clamp-1">Min. {{ $pkg->minimum_participants }} siswa</p>
                                    </div>
                                    <div class="text-right shrink-0 ml-3">
                                        @if ($pkg->hasDiscount())
                                            <div class="text-[10px] line-through text-stone-400 font-semibold">Rp {{ number_format($pkg->original_price_per_person, 0, ',', '.') }}</div>
                                            <div class="font-extrabold text-sm text-rose-600">Rp {{ number_format($pkg->price_per_person, 0, ',', '.') }}</div>
                                        @else
                                            <div class="font-extrabold text-sm text-teal-800">Rp {{ number_format($pkg->price_per_person, 0, ',', '.') }}</div>
                                        @endif
                                        <div class="text-[10px] text-stone-400">/siswa</div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <a href="{{ route('tickets.index') }}"
                           class="block w-full py-2.5 text-center text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition">
                            Lihat Semua Tiket & Paket &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Sekilas Keunggulan --}}
<section class="py-16 bg-white border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900">
                Mengapa Memilih The Nice Park Rumpin?
            </h2>
            <p class="text-sm text-stone-600 mt-2">
                Sistem ticketing resmi yang mempermudah kunjungan perorangan maupun rombongan sekolah.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-6 rounded-2xl bg-stone-50 border border-stone-200/80">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-lg mb-4">
                    1
                </div>
                <h3 class="font-bold text-base text-stone-900 mb-2">Pemesanan Tiket Mandiri</h3>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Pilih tanggal kedatangan, tentukan jumlah tiket, dan hitung total tagihan otomatis di server dengan akurat.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-stone-50 border border-stone-200/80">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-lg mb-4">
                    2
                </div>
                <h3 class="font-bold text-base text-stone-900 mb-2">Verifikasi Paket Sekolah</h3>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Pengajuan paket kunjungan sekolah ditinjau terlebih dahulu oleh admin demi kenyamanan jadwal sebelum pembayaran dilakukan.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-stone-50 border border-stone-200/80">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-lg mb-4">
                    3
                </div>
                <h3 class="font-bold text-base text-stone-900 mb-2">E-Ticket Digital Resmi</h3>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Setelah pembayaran terverifikasi aman lewat Midtrans, e-ticket ber-barcode langsung diterbitkan dan siap dicetak.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
