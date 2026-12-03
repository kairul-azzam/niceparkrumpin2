@extends('layouts.app')

@section('title', $schoolPackage->name . ' - Paket Kunjungan Sekolah The Nice Park Rumpin')

@section('content')
<div class="park-shell py-10">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-[#6B7F67] mb-7">
        <a href="{{ route('home') }}" class="hover:text-[#1E3A2E] transition">Beranda</a>
        <span>/</span>
        <a href="{{ route('school-packages.index') }}" class="hover:text-[#1E3A2E] transition">Katalog Paket Sekolah</a>
        <span>/</span>
        <span class="text-[#0F1F17] font-semibold truncate">{{ $schoolPackage->name }}</span>
    </nav>

    {{-- Detail Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        {{-- Kolom Kiri: Foto & Deskripsi (Terlihat Bersamaan) --}}
        <div class="lg:col-span-7 space-y-5">
            {{-- Foto Utama --}}
            <div class="h-60 sm:h-72 rounded-[24px] bg-[#E4F3D8] border-2 border-[#CFE6BD] shadow-[0_6px_0_rgba(46,125,50,.12)] overflow-hidden flex items-center justify-center relative">
                @if ($schoolPackage->image && file_exists(public_path('images/packages/' . $schoolPackage->image)))
                    <img src="{{ asset('images/packages/' . $schoolPackage->image) }}"
                         alt="{{ $schoolPackage->name }}"
                         style="object-position: {{ $schoolPackage->image_position ?? '50% 50%' }};"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-[linear-gradient(145deg,#2E7D32,#17331F)] text-[#D8EDC6] flex items-center justify-center">
                        <svg class="h-20 w-20 opacity-85" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                @endif

                @if ($schoolPackage->hasDiscount())
                    <div class="absolute top-3.5 left-3.5 z-10">
                        <span class="inline-flex -rotate-3 items-center gap-1.5 rounded-xl border-2 border-white bg-gradient-to-br from-[#F25C54] via-[#EE4B43] to-[#F7A531] px-3 py-1.5 font-serif text-xs font-extrabold tracking-wide text-white shadow-[0_4px_0_rgba(23,51,31,0.3)]">
                            <svg class="h-3.5 w-3.5 text-[#FFC72C]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                            </svg>
                            <span>PROMO HEMAT {{ $schoolPackage->discount_percentage }}%</span>
                        </span>
                    </div>
                @endif

                <div class="absolute top-3.5 right-3.5 z-10">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/95 text-[#17331F] border-2 border-[#CFE6BD] shadow-xs">
                        Minimal {{ $schoolPackage->minimum_participants }} Siswa
                    </span>
                </div>
            </div>

            {{-- Deskripsi Paket --}}
            <div class="park-card p-5 sm:p-6 space-y-4">
                <h2 class="font-serif text-xl font-extrabold text-[#17331F]">Rincian &amp; Program Kegiatan</h2>
                <div class="text-sm text-[#2C4A31] leading-relaxed whitespace-pre-line">{{ $schoolPackage->description }}</div>

                {{-- Ketentuan Pengajuan --}}
                <div class="pt-4 border-t border-[#CFE6BD] space-y-3">
                    <h3 class="text-xs font-extrabold text-[#5F8F5A] uppercase tracking-wider">Prosedur Kunjungan Rombongan Sekolah:</h3>
                    <ul class="space-y-2.5 text-xs text-[#2C4A31] leading-relaxed">
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-[#FFC72C] text-[#17331F] font-extrabold flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <span><strong class="text-[#17331F]">Isi Formulir Pengajuan:</strong> Lengkapi data nama sekolah, nama penanggung jawab, tanggal rencana kunjungan, dan jumlah peserta (minimal {{ $schoolPackage->minimum_participants }} orang).</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-[#2E7D32] text-white font-extrabold flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <span><strong class="text-[#17331F]">Peninjauan oleh Administrator:</strong> Tim pengelola taman akan memverifikasi kesiapan jadwal dan fasilitas. Anda dapat memantau status persetujuan di menu "Pengajuan Saya".</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-[#8FD3F4] text-[#17331F] font-extrabold flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <span><strong class="text-[#17331F]">Pembayaran &amp; E-Ticket:</strong> Setelah status disetujui (Approved), tombol pembayaran online via Midtrans akan otomatis aktif. E-ticket rombongan terbit setelah verifikasi pelunasan.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Card Simulasi Biaya & Aksi Pengajuan (Sticky) --}}
        <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-24">
            <div class="park-card p-6 sm:p-8 space-y-6">
                <div>
                    <span class="text-xs font-bold text-[#1E3A2E] bg-[#C7CBB8]/40 px-3 py-1 rounded-full border border-[#C7CBB8] inline-block mb-3">
                        Paket Rombongan Edukasi
                    </span>
                    <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0F1F17]">
                        {{ $schoolPackage->name }}
                    </h1>
                </div>

                {{-- Harga & Diskon --}}
                @if ($schoolPackage->hasDiscount())
                    <div class="p-5 rounded-2xl bg-[#C7CBB8]/30 border border-[#C7CBB8] space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-[#1E3A2E] uppercase tracking-wider">
                                Tarif Promo Khusus Rombongan
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#1E3A2E] text-[#C7CBB8]">
                                HEMAT {{ $schoolPackage->discount_percentage }}%
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between pt-1">
                            <span class="text-xs text-[#6B7F67]">Tarif Normal:</span>
                            <span class="text-sm line-through text-[#6B7F67] font-semibold">
                                Rp {{ number_format($schoolPackage->original_price_per_person, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between pt-1.5 border-t border-[#C7CBB8]">
                            <span class="text-xs font-bold text-[#0F1F17]">Tarif Promo:</span>
                            <div class="text-right">
                                <span class="text-2xl sm:text-3xl font-extrabold text-[#1E3A2E]">
                                    Rp {{ number_format($schoolPackage->price_per_person, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-[#6B7F67]">/siswa</span>
                            </div>
                        </div>
                        <div class="text-right text-[11px] text-[#3E5A3F] font-bold pt-0.5">
                            Sekolah hemat Rp {{ number_format($schoolPackage->savings_per_person, 0, ',', '.') }} per siswa
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-2xl bg-[#F3F4EE] border border-[#C7CBB8] flex items-baseline justify-between">
                        <span class="text-xs font-semibold text-[#6B7F67] uppercase">Tarif per Peserta</span>
                        <div class="text-right">
                            <span class="text-2xl sm:text-3xl font-extrabold text-[#1E3A2E]">
                                Rp {{ number_format($schoolPackage->price_per_person, 0, ',', '.') }}
                            </span>
                            <span class="text-xs text-[#6B7F67]">/siswa</span>
                        </div>
                    </div>
                @endif

                {{-- Kalkulator Simulasi Biaya Cepat (Front-end Interaktif) --}}
                <div class="p-5 rounded-2xl bg-[#F3F4EE] border border-[#C7CBB8] space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#0F1F17]">Simulasi Estimasi Biaya</span>
                        <span class="text-[11px] text-[#6B7F67] font-medium">Min. {{ $schoolPackage->minimum_participants }} siswa</span>
                    </div>

                    <div>
                        <label for="calc-count" class="block text-[11px] font-semibold text-[#3D4337] mb-1.5">
                            Rencana Jumlah Peserta:
                        </label>
                        <input type="number"
                               id="calc-count"
                               min="{{ $schoolPackage->minimum_participants }}"
                               value="{{ $schoolPackage->minimum_participants }}"
                               class="park-input">
                    </div>

                    <div class="pt-2.5 border-t border-[#C7CBB8] flex items-center justify-between text-xs">
                        <span class="font-medium text-[#3D4337]">Total Estimasi Tagihan:</span>
                        <span id="calc-result" class="font-extrabold text-base text-[#1E3A2E]">
                            Rp {{ number_format($schoolPackage->price_per_person * $schoolPackage->minimum_participants, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- Tombol Tindakan Aksi --}}
                @guest
                    <div class="space-y-3">
                        <div class="p-4 rounded-2xl bg-[#C7CBB8]/30 border border-[#C7CBB8] text-[#3D4337] text-xs leading-relaxed">
                            <strong class="text-[#0F1F17]">Ingin mengajukan paket ini untuk sekolah Anda?</strong><br>
                            Silakan masuk atau daftar akun terlebih dahulu untuk mengisi formulir pengajuan.
                        </div>
                        <a href="{{ route('login') }}"
                           class="block w-full py-3.5 text-center font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] rounded-full transition text-sm">
                            Masuk untuk Mengajukan
                        </a>
                        <a href="{{ route('register') }}"
                           class="block w-full py-2.5 text-center font-semibold text-[#1E3A2E] hover:bg-[#C7CBB8]/30 rounded-full transition text-xs">
                            Daftar Akun Pengunjung
                        </a>
                    </div>
                @else
                    @if (Auth::user()->isCustomer())
                        <div class="space-y-3">
                            <div class="p-3.5 rounded-2xl bg-[#C7CBB8]/30 border border-[#C7CBB8] text-[#3D4337] text-xs leading-relaxed">
                                Anda dapat langsung mengisi form data sekolah, penanggung jawab, serta tanggal rencana kunjungan.
                            </div>
                            <a href="{{ route('customer.school-applications.create', ['package_id' => $schoolPackage->id]) }}"
                               class="block w-full py-3.5 text-center font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] rounded-full transition text-sm">
                                Ajukan Paket Sekolah Ini &rarr;
                            </a>
                        </div>
                    @else
                        <div class="p-4 rounded-2xl bg-[#F3F4EE] border border-[#C7CBB8] text-[#3D4337] text-xs">
                            Anda masuk sebagai <strong>Administrator</strong>.
                        </div>
                        <a href="{{ route('admin.school-packages.edit', $schoolPackage) }}"
                           class="block w-full py-3 text-center font-semibold text-[#0F1F17] bg-[#C7CBB8] hover:bg-[#b8bda8] rounded-full transition text-xs">
                            Edit Paket Ini di Panel Admin
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </div>

    {{-- Rekomendasi Paket Lainnya --}}
    @if ($otherPackages->count() > 0)
        <div class="mt-16 pt-12 border-t border-[#C7CBB8]">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-serif text-2xl font-semibold text-[#0F1F17]">Pilihan Paket Sekolah Lainnya</h3>
                    <p class="text-xs text-[#6B7F67] mt-1">Bandingkan ragam paket edukasi menarik lainnya untuk rombongan siswa.</p>
                </div>
                <a href="{{ route('school-packages.index') }}" class="text-xs font-bold text-[#1E3A2E] hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach ($otherPackages as $other)
                    <a href="{{ route('school-packages.show', $other) }}"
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
                                Rp {{ number_format($other->price_per_person, 0, ',', '.') }}
                                <span class="text-[10px] text-[#6B7F67] font-normal">/siswa</span>
                            </span>
                            <span class="text-xs text-[#6B7F67] group-hover:text-[#1E3A2E] transition">&rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

{{-- Script Kalkulator Simulasi Biaya --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('calc-count');
        const result = document.getElementById('calc-result');
        const pricePerPerson = {{ (float) $schoolPackage->price_per_person }};
        const minParticipants = {{ (int) $schoolPackage->minimum_participants }};

        function updateEstimate() {
            let count = parseInt(input.value) || 0;
            if (count < minParticipants) {
                count = minParticipants;
            }
            const total = count * pricePerPerson;
            result.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        if (input) {
            input.addEventListener('input', updateEstimate);
        }
    });
</script>
@endsection
