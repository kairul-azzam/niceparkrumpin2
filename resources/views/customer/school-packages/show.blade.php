@extends('layouts.app')

@section('title', $schoolPackage->name . ' - Paket Kunjungan Sekolah The Nice Park Rumpin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-stone-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
        <span>/</span>
        <a href="{{ route('school-packages.index') }}" class="hover:text-emerald-700">Katalog Paket Sekolah</a>
        <span>/</span>
        <span class="text-stone-900 font-semibold truncate">{{ $schoolPackage->name }}</span>
    </nav>

    {{-- Detail Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Kolom Kiri: Foto, Deskripsi, Fasilitas --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Foto Utama --}}
            <div class="h-72 sm:h-96 rounded-3xl bg-stone-100 border border-stone-200/80 overflow-hidden flex items-center justify-center relative shadow-xs">
                @if ($schoolPackage->image && file_exists(public_path('images/packages/' . $schoolPackage->image)))
                    <img src="{{ asset('images/packages/' . $schoolPackage->image) }}"
                         alt="{{ $schoolPackage->name }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-teal-100 to-emerald-50 flex items-center justify-center">
                        <span class="text-8xl">🎒</span>
                    </div>
                @endif

                @if ($schoolPackage->hasDiscount())
                    <div class="absolute top-4 left-4 z-10">
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-rose-600 text-white shadow-md flex items-center gap-1.5">
                            <span>🔥</span>
                            <span>PROMO HEMAT {{ $schoolPackage->discount_percentage }}%</span>
                        </span>
                    </div>
                @endif

                <div class="absolute top-4 right-4">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-teal-800 text-white shadow-md">
                        Minimal {{ $schoolPackage->minimum_participants }} Siswa
                    </span>
                </div>
            </div>

            {{-- Deskripsi Paket --}}
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200/80 shadow-xs space-y-4">
                <h2 class="text-xl font-black text-stone-900 tracking-tight">Rincian & Program Kegiatan</h2>
                <div class="text-sm text-stone-600 leading-relaxed whitespace-pre-line">
                    {{ $schoolPackage->description }}
                </div>

                {{-- Ketentuan Pengajuan --}}
                <div class="pt-6 border-t border-stone-100 space-y-3">
                    <h3 class="text-xs font-bold text-stone-400 uppercase tracking-wider">Prosedur Kunjungan Rombongan Sekolah:</h3>
                    <ul class="space-y-2.5 text-xs text-stone-600">
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <span><strong>Isi Formulir Pengajuan:</strong> Lengkapi data nama sekolah, nama penanggung jawab, tanggal rencana kunjungan, dan jumlah peserta (minimal {{ $schoolPackage->minimum_participants }} orang).</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <span><strong>Peninjauan oleh Administrator:</strong> Tim pengelola taman akan memverifikasi kesiapan jadwal dan fasilitas. Anda dapat memantau status persetujuan di menu "Pengajuan Saya".</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <span><strong>Pembayaran & E-Ticket:</strong> Setelah status disetujui (Approved), tombol pembayaran online via Midtrans akan otomatis aktif. E-ticket rombongan terbit setelah verifikasi pelunasan.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Card Simulasi Biaya & Aksi Pengajuan (Sticky) --}}
        <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-24">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-md space-y-6">
                <div>
                    <span class="text-xs font-semibold text-teal-800 bg-teal-50 px-3 py-1 rounded-full border border-teal-200 inline-block mb-2">
                        Paket Rombongan Edukasi
                    </span>
                    <h1 class="text-2xl font-black text-stone-900 tracking-tight">
                        {{ $schoolPackage->name }}
                    </h1>
                </div>

                {{-- Harga & Diskon --}}
                @if ($schoolPackage->hasDiscount())
                    <div class="p-5 rounded-2xl bg-gradient-to-br from-rose-50 to-orange-50/50 border border-rose-200 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-rose-700 uppercase tracking-wider flex items-center gap-1">
                                <span>⚡</span>
                                <span>Tarif Promo Khusus Rombongan</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-black bg-rose-600 text-white shadow-xs">
                                HEMAT {{ $schoolPackage->discount_percentage }}%
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between pt-1">
                            <span class="text-xs text-stone-500">Tarif Normal:</span>
                            <span class="text-sm line-through text-stone-400 font-bold">
                                Rp {{ number_format($schoolPackage->original_price_per_person, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between pt-1.5 border-t border-rose-200/60">
                            <span class="text-xs font-bold text-stone-800">Tarif Promo:</span>
                            <div class="text-right">
                                <span class="text-2xl sm:text-3xl font-black text-rose-600">
                                    Rp {{ number_format($schoolPackage->price_per_person, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-stone-400">/siswa</span>
                            </div>
                        </div>
                        <div class="text-right text-[11px] text-emerald-700 font-bold pt-0.5">
                            ✨ Sekolah hemat Rp {{ number_format($schoolPackage->savings_per_person, 0, ',', '.') }} per siswa!
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/70 flex items-baseline justify-between">
                        <span class="text-xs font-semibold text-stone-500 uppercase">Tarif per Peserta</span>
                        <div class="text-right">
                            <span class="text-2xl sm:text-3xl font-black text-emerald-700">
                                Rp {{ number_format($schoolPackage->price_per_person, 0, ',', '.') }}
                            </span>
                            <span class="text-xs text-stone-400">/siswa</span>
                        </div>
                    </div>
                @endif

                {{-- Kalkulator Simulasi Biaya Cepat (Front-end Interaktif) --}}
                <div class="p-5 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-900">💡 Simulasi Estimasi Biaya</span>
                        <span class="text-[11px] text-emerald-700">Min. {{ $schoolPackage->minimum_participants }} siswa</span>
                    </div>

                    <div>
                        <label for="calc-count" class="block text-[11px] font-semibold text-stone-600 mb-1">
                            Rencana Jumlah Peserta:
                        </label>
                        <input type="number"
                               id="calc-count"
                               min="{{ $schoolPackage->minimum_participants }}"
                               value="{{ $schoolPackage->minimum_participants }}"
                               class="w-full px-3 py-2 text-sm rounded-xl border border-stone-300 bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div class="pt-2 border-t border-emerald-200/60 flex items-center justify-between text-xs">
                        <span class="font-medium text-stone-600">Total Estimasi Tagihan:</span>
                        <span id="calc-result" class="font-black text-base text-emerald-800">
                            Rp {{ number_format($schoolPackage->price_per_person * $schoolPackage->minimum_participants, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- Tombol Tindakan Aksi --}}
                @guest
                    <div class="space-y-3">
                        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs">
                            <strong>Ingin mengajukan paket ini untuk sekolah Anda?</strong><br>
                            Silakan masuk atau daftar akun terlebih dahulu untuk mengisi formulir pengajuan.
                        </div>
                        <a href="{{ route('login') }}"
                           class="block w-full py-3.5 text-center font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-md shadow-emerald-200 transition text-sm">
                            Masuk untuk Mengajukan
                        </a>
                        <a href="{{ route('register') }}"
                           class="block w-full py-2.5 text-center font-semibold text-emerald-700 hover:bg-emerald-50 rounded-xl transition text-xs">
                            Daftar Akun Pengunjung
                        </a>
                    </div>
                @else
                    @if (Auth::user()->isCustomer())
                        <div class="space-y-3">
                            <div class="p-3.5 rounded-xl bg-teal-50 border border-teal-200 text-teal-900 text-xs leading-relaxed">
                                Anda dapat langsung mengisi form data sekolah, penanggung jawab, serta tanggal rencana kunjungan.
                            </div>
                            <a href="{{ route('customer.school-applications.create', ['package_id' => $schoolPackage->id]) }}"
                               class="block w-full py-3.5 text-center font-bold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-xl shadow-md shadow-emerald-200 transition text-sm">
                                📝 Ajukan Paket Sekolah Ini
                            </a>
                        </div>
                    @else
                        {{-- Admin View --}}
                        <div class="p-4 rounded-2xl bg-stone-100 border border-stone-200 text-stone-700 text-xs">
                            Anda masuk sebagai <strong>Administrator</strong>.
                        </div>
                        <a href="{{ route('admin.school-packages.edit', $schoolPackage) }}"
                           class="block w-full py-3 text-center font-semibold text-stone-800 bg-stone-200 hover:bg-stone-300 rounded-xl transition text-xs">
                            Edit Paket Ini di Panel Admin
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </div>

    {{-- Rekomendasi Paket Lainnya --}}
    @if ($otherPackages->count() > 0)
        <div class="mt-16 pt-12 border-t border-stone-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-xl font-extrabold text-stone-900">Pilihan Paket Sekolah Lainnya</h3>
                    <p class="text-xs text-stone-500">Bandingkan ragam paket edukasi menarik lainnya untuk rombongan siswa.</p>
                </div>
                <a href="{{ route('school-packages.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach ($otherPackages as $other)
                    <a href="{{ route('school-packages.show', $other) }}"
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
                                Rp {{ number_format($other->price_per_person, 0, ',', '.') }}
                                <span class="text-[10px] text-stone-400 font-normal">/siswa</span>
                            </span>
                            <span class="text-xs text-stone-400 group-hover:text-emerald-600 transition">&rarr;</span>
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
