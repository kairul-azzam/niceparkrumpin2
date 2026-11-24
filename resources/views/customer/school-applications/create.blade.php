@extends('layouts.app')

@section('title', 'Formulir Pengajuan Paket Kunjungan Sekolah - The Nice Park Rumpin')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    {{-- Header --}}
    <div>
        <a href="{{ route('school-packages.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline flex items-center gap-1 mb-2">
            &larr; Kembali ke Katalog Paket Sekolah
        </a>
        <h1 class="text-2xl sm:text-3xl font-black text-stone-900 tracking-tight">Formulir Pengajuan Paket Sekolah</h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-1">
            Lengkapi data rombongan sekolah Anda. Pengajuan ini akan ditinjau dan diverifikasi oleh Administrator terlebih dahulu sebelum pembayaran dibuka.
        </p>
    </div>

    {{-- Banner Alur Penting --}}
    <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200 text-teal-900 text-xs flex items-start gap-3">
        <span class="text-xl">ℹ️</span>
        <div class="leading-relaxed">
            <strong>Catatan Penting:</strong> Setelah formulir ini dikirim, status pengajuan Anda menjadi <span class="font-bold uppercase tracking-wider text-teal-950">Pending</span>. Anda baru dapat membayar tagihan setelah admin menyetujui pengajuan Anda.
        </div>
    </div>

    {{-- Form Pengajuan --}}
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200/90 shadow-sm">
        <form method="POST" action="{{ route('customer.school-applications.store') }}" id="apply-form" class="space-y-6">
            @csrf

            {{-- 1. Pilihan Paket Sekolah --}}
            <div>
                <label for="school_package_id" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                    Pilih Paket Kunjungan <span class="text-rose-500">*</span>
                </label>
                <select id="school_package_id"
                        name="school_package_id"
                        required
                        class="w-full px-4 py-3 rounded-xl border {{ $errors->has('school_package_id') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    <option value="" disabled {{ !old('school_package_id', $selectedPackageId) ? 'selected' : '' }}>
                        -- Pilih salah satu paket sekolah --
                    </option>
                    @foreach ($packages as $pkg)
                        <option value="{{ $pkg->id }}"
                                data-price="{{ $pkg->price_per_person }}"
                                data-min="{{ $pkg->minimum_participants }}"
                                {{ old('school_package_id', $selectedPackageId) == $pkg->id ? 'selected' : '' }}>
                            {{ $pkg->name }} — Rp {{ number_format($pkg->price_per_person, 0, ',', '.') }}/siswa (Min. {{ $pkg->minimum_participants }} orang)
                        </option>
                    @endforeach
                </select>
                @error('school_package_id')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- 2. Nama Sekolah & Penanggung Jawab --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="school_name" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                        Nama Sekolah / Madrasah <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="school_name"
                           name="school_name"
                           value="{{ old('school_name') }}"
                           required
                           placeholder="Contoh: SMP Negeri 1 Rumpin"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('school_name') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    @error('school_name')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="responsible_person" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                        Nama Guru / Koordinator <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="responsible_person"
                           name="responsible_person"
                           value="{{ old('responsible_person', Auth::user()->name) }}"
                           required
                           placeholder="Contoh: Pak Ahmad, S.Pd."
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('responsible_person') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    @error('responsible_person')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- 3. Tanggal Kunjungan & Jumlah Peserta --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="visit_date" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                        Rencana Tanggal Kunjungan <span class="text-rose-500">*</span>
                    </label>
                    <input type="date"
                           id="visit_date"
                           name="visit_date"
                           value="{{ old('visit_date', date('Y-m-d', strtotime('+7 days'))) }}"
                           min="{{ date('Y-m-d') }}"
                           required
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('visit_date') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    @error('visit_date')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="participant_count" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                        Jumlah Siswa / Peserta <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           id="participant_count"
                           name="participant_count"
                           value="{{ old('participant_count', 30) }}"
                           min="1"
                           required
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('participant_count') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    <p id="min-hint" class="mt-1 text-[11px] text-stone-400">Minimal peserta disesuaikan dengan syarat paket.</p>
                    @error('participant_count')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Kotak Estimasi Biaya --}}
            <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200 flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Estimasi Total Tagihan</span>
                    <span id="display-total" class="text-2xl font-black text-emerald-700">Rp 0</span>
                </div>
                <div class="text-right text-xs text-stone-400">
                    *Dihitung otomatis:<br>Peserta &times; Tarif per siswa
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-3">
                <a href="{{ route('school-packages.index') }}"
                   class="px-5 py-2.5 rounded-xl text-sm font-semibold text-stone-700 hover:bg-stone-100 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 shadow-md shadow-emerald-200 transition">
                    Kirim Pengajuan Sekolah &rarr;
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('school_package_id');
        const inputCount = document.getElementById('participant_count');
        const displayTotal = document.getElementById('display-total');
        const minHint = document.getElementById('min-hint');

        function updateCost() {
            const selectedOpt = select.options[select.selectedIndex];
            if (!selectedOpt || !selectedOpt.value) return;

            const price = parseFloat(selectedOpt.dataset.price) || 0;
            const min = parseInt(selectedOpt.dataset.min) || 1;
            const count = parseInt(inputCount.value) || 0;

            inputCount.min = min;
            minHint.textContent = 'Minimal peserta untuk paket ini: ' + min + ' orang siswa.';

            const total = count * price;
            displayTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        select.addEventListener('change', updateCost);
        inputCount.addEventListener('input', updateCost);

        updateCost();
    });
</script>
@endsection
