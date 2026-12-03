@extends('layouts.app')

@section('title', 'Formulir Pengajuan Paket Kunjungan Sekolah - The Nice Park Rumpin')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    {{-- Header --}}
    <div>
        <a href="{{ route('school-packages.index') }}" class="text-xs font-bold text-[#1E3A2E] hover:underline inline-flex items-center gap-1 mb-2.5">
            &larr; Kembali ke Katalog Paket Sekolah
        </a>
        <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0F1F17] tracking-tight">Formulir Pengajuan Paket Sekolah</h1>
        <p class="text-xs sm:text-sm text-[#3D4337]/85 mt-1.5">
            Lengkapi data rombongan sekolah Anda. Pengajuan ini akan ditinjau dan diverifikasi oleh Administrator terlebih dahulu sebelum pembayaran dibuka.
        </p>
    </div>

    {{-- Banner Alur Penting --}}
    <div class="p-4 rounded-2xl bg-[#C7CBB8]/35 border border-[#C7CBB8] text-[#3D4337] text-xs flex items-start gap-3">
        <span class="w-5 h-5 rounded-full bg-[#1E3A2E] text-[#C7CBB8] flex items-center justify-center text-[11px] font-bold shrink-0 mt-0.5">i</span>
        <div class="leading-relaxed">
            <strong class="text-[#0F1F17]">Catatan Penting:</strong> Setelah formulir ini dikirim, status pengajuan Anda menjadi <span class="font-bold uppercase tracking-wider text-[#1E3A2E]">Pending</span>. Anda baru dapat membayar tagihan setelah admin menyetujui pengajuan Anda.
        </div>
    </div>

    {{-- Form Pengajuan --}}
    <div class="park-card p-6 sm:p-8">
        <form method="POST" action="{{ route('customer.school-applications.store') }}" id="apply-form" class="space-y-6">
            @csrf

            {{-- 1. Pilihan Paket Sekolah --}}
            <div>
                <label for="school_package_id" class="block text-xs font-bold text-[#0F1F17] uppercase tracking-wider mb-2">
                    Pilih Paket Kunjungan <span class="text-rose-500">*</span>
                </label>
                <select id="school_package_id"
                        name="school_package_id"
                        required
                        class="park-input {{ $errors->has('school_package_id') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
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
                    <label for="school_name" class="block text-xs font-bold text-[#0F1F17] uppercase tracking-wider mb-2">
                        Nama Sekolah / Madrasah <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="school_name"
                           name="school_name"
                           value="{{ old('school_name') }}"
                           required
                           placeholder="Contoh: SMP Negeri 1 Rumpin"
                           class="park-input {{ $errors->has('school_name') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                    @error('school_name')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="responsible_person" class="block text-xs font-bold text-[#0F1F17] uppercase tracking-wider mb-2">
                        Nama Guru / Koordinator <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="responsible_person"
                           name="responsible_person"
                           value="{{ old('responsible_person', Auth::user()->name) }}"
                           required
                           placeholder="Contoh: Pak Ahmad, S.Pd."
                           class="park-input {{ $errors->has('responsible_person') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                    @error('responsible_person')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- 3. Tanggal Kunjungan & Jumlah Peserta --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="visit_date" class="block text-xs font-bold text-[#0F1F17] uppercase tracking-wider mb-2">
                        Rencana Tanggal Kunjungan <span class="text-rose-500">*</span>
                    </label>
                    <input type="date"
                           id="visit_date"
                           name="visit_date"
                           value="{{ old('visit_date', date('Y-m-d', strtotime('+7 days'))) }}"
                           min="{{ date('Y-m-d') }}"
                           required
                           class="park-input {{ $errors->has('visit_date') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                    @error('visit_date')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="participant_count" class="block text-xs font-bold text-[#0F1F17] uppercase tracking-wider mb-2">
                        Jumlah Siswa / Peserta <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           id="participant_count"
                           name="participant_count"
                           value="{{ old('participant_count', 30) }}"
                           min="1"
                           required
                           class="park-input {{ $errors->has('participant_count') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                    <p id="min-hint" class="mt-1.5 text-[11px] text-[#6B7F67]">Minimal peserta disesuaikan dengan syarat paket.</p>
                    @error('participant_count')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Kotak Estimasi Biaya --}}
            <div class="p-5 rounded-2xl bg-[#F3F4EE] border border-[#C7CBB8] flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider block">Estimasi Total Tagihan</span>
                    <span id="display-total" class="text-2xl font-extrabold text-[#1E3A2E]">Rp 0</span>
                </div>
                <div class="text-right text-xs text-[#6B7F67]">
                    *Dihitung otomatis:<br>Peserta &times; Tarif per siswa
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="pt-4 border-t border-[#C7CBB8]/60 flex items-center justify-end gap-3">
                <a href="{{ route('school-packages.index') }}"
                   class="px-5 py-2.5 rounded-full text-sm font-semibold text-[#3D4337] hover:bg-[#F3F4EE] transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-3 rounded-full text-sm font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition cursor-pointer">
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
