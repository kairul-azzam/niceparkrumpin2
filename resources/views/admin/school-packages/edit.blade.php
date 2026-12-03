@extends('layouts.admin')

@section('title', 'Edit Paket Sekolah - ' . $schoolPackage->name)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.school-packages.index') }}" class="text-xs font-semibold text-[#1E3A2E] hover:underline flex items-center gap-1 mb-1">
                &larr; Kembali ke Daftar Paket
            </a>
            <h1 class="text-xl font-black text-[#0F1F17] tracking-tight">Edit Paket Sekolah</h1>
        </div>
    </div>

    {{-- Form Edit Paket --}}
    <div class="bg-white p-8 rounded-2xl border border-[#C7CBB8] shadow-xs">
        <form method="POST" action="{{ route('admin.school-packages.update', $schoolPackage) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama Paket --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-[#3D4337] mb-1.5">
                    Nama Paket Kunjungan <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $schoolPackage->name) }}"
                       required
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/30' : 'border-[#C7CBB8]' }} focus:ring-2 focus:ring-[#1E3A2E] focus:border-[#1E3A2E] text-sm transition">
                @error('name')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi Paket --}}
            <div>
                <label for="description" class="block text-sm font-semibold text-[#3D4337] mb-1.5">
                    Deskripsi & Fasilitas Paket <span class="text-rose-500">*</span>
                </label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          required
                          class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('description') ? 'border-rose-400 bg-rose-50/30' : 'border-[#C7CBB8]' }} focus:ring-2 focus:ring-[#1E3A2E] focus:border-[#1E3A2E] text-sm transition">{{ old('description', $schoolPackage->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pengaturan Tarif, Diskon, dan Minimal Peserta --}}
            <div class="bg-[#F3F4EE]/70 p-5 rounded-2xl border border-[#C7CBB8]/90 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-[#3D4337] uppercase tracking-wider flex items-center gap-1.5">
                        <span>🏷️</span>
                        <span>Pengaturan Tarif Paket & Diskon Promo Rombongan</span>
                    </span>
                    <span class="text-[11px] text-[#6B7F67]">Atur tarif promo khusus sekolah</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Harga Per Siswa --}}
                    <div>
                        <label for="price_per_person" class="block text-xs font-bold text-[#3D4337] mb-1.5">
                            Tarif Jual Per Siswa (Rp) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number"
                               id="price_per_person"
                               name="price_per_person"
                               value="{{ old('price_per_person', (int)$schoolPackage->price_per_person) }}"
                               required
                               min="0"
                               step="1000"
                               placeholder="Contoh: 50000"
                               class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('price_per_person') ? 'border-rose-400 bg-rose-50/30' : 'border-[#C7CBB8] bg-white' }} focus:ring-2 focus:ring-[#1E3A2E] focus:border-[#1E3A2E] text-sm font-bold text-[#1E3A2E] transition">
                        <p class="mt-1 text-[11px] text-[#6B7F67]">Tarif aktif per peserta yang akan dikalikan dengan jumlah siswa.</p>
                        @error('price_per_person')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Harga Normal Sebelum Diskon (Harga Coret) --}}
                    <div>
                        <label for="original_price_per_person" class="block text-xs font-bold text-[#3D4337] mb-1.5 flex items-center justify-between">
                            <span>Tarif Asli / Sebelum Diskon (Rp)</span>
                            <span class="text-[10px] text-amber-600 font-semibold bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200">Harga Coret</span>
                        </label>
                        <input type="number"
                               id="original_price_per_person"
                               name="original_price_per_person"
                               value="{{ old('original_price_per_person', $schoolPackage->original_price_per_person ? (int)$schoolPackage->original_price_per_person : '') }}"
                               min="0"
                               step="1000"
                               placeholder="Contoh: 65000 (Kosongkan jika normal)"
                               class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('original_price_per_person') ? 'border-rose-400 bg-rose-50/30' : 'border-[#C7CBB8] bg-white' }} focus:ring-2 focus:ring-[#1E3A2E] focus:border-[#1E3A2E] text-sm transition">
                        <p class="mt-1 text-[11px] text-[#6B7F67]">Jika diisi lebih besar dari tarif jual, akan muncul coretan harga.</p>
                        @error('original_price_per_person')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Live Preview Diskon Box --}}
                <div id="discount-package-preview-box" class="{{ $schoolPackage->hasDiscount() ? '' : 'hidden' }} p-3.5 bg-[#C7CBB8]/35/90 border border-[#C7CBB8] rounded-xl text-xs text-[#0F1F17] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-md bg-rose-500 text-white font-black text-[11px]" id="preview-package-badge">
                            HEMAT {{ $schoolPackage->discount_percentage }}%
                        </span>
                        <span class="text-[#6B7F67] line-through font-semibold text-xs" id="preview-package-original">
                            Rp {{ number_format($schoolPackage->original_price_per_person ?? 0, 0, ',', '.') }}
                        </span>
                        <span class="font-black text-[#1E3A2E] text-sm" id="preview-package-final">
                            Rp {{ number_format($schoolPackage->price_per_person, 0, ',', '.') }} /siswa
                        </span>
                    </div>
                    <span class="text-[11px] font-semibold text-[#1E3A2E]" id="preview-package-savings">
                        Hemat Rp {{ number_format($schoolPackage->savings_per_person, 0, ',', '.') }}/siswa
                    </span>
                </div>

                {{-- Minimal Peserta --}}
                <div class="pt-2 border-t border-[#C7CBB8]/60">
                    <label for="minimum_participants" class="block text-xs font-bold text-[#3D4337] mb-1.5">
                        Minimal Jumlah Peserta Rombongan (Siswa) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           id="minimum_participants"
                           name="minimum_participants"
                           value="{{ old('minimum_participants', $schoolPackage->minimum_participants) }}"
                           required
                           min="1"
                           placeholder="Contoh: 30"
                           class="w-full sm:w-1/2 px-4 py-2.5 rounded-xl border {{ $errors->has('minimum_participants') ? 'border-rose-400 bg-rose-50/30' : 'border-[#C7CBB8] bg-white' }} focus:ring-2 focus:ring-[#1E3A2E] focus:border-[#1E3A2E] text-sm transition">
                    @error('minimum_participants')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Preview & Ganti Gambar --}}
            <div>
                <label class="block text-sm font-semibold text-[#3D4337] mb-1.5">
                    Foto / Gambar Paket
                </label>

                @if ($schoolPackage->image && file_exists(public_path('images/packages/' . $schoolPackage->image)))
                    <div class="mb-3 flex items-center gap-3 p-3 bg-[#F3F4EE] rounded-xl border border-[#C7CBB8]">
                        <img src="{{ asset('images/packages/' . $schoolPackage->image) }}"
                             alt="{{ $schoolPackage->name }}"
                             class="w-16 h-16 object-cover rounded-lg border border-[#C7CBB8]">
                        <div class="text-xs text-[#3D4337]">
                            <span class="font-semibold text-[#0F1F17]">Gambar saat ini:</span> {{ $schoolPackage->image }}<br>
                            <span class="text-[#6B7F67]">Pilih berkas baru jika ingin mengganti gambar.</span>
                        </div>
                    </div>
                @endif

                <input type="file"
                       id="image"
                       name="image"
                       accept="image/png,image/jpeg,image/webp"
                       class="block w-full text-xs text-[#6B7F67] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#C7CBB8]/35 file:text-[#1E3A2E] hover:file:bg-[#C7CBB8]/45 cursor-pointer">
                <p class="mt-1.5 text-[11px] text-[#6B7F67]">Format: JPG, PNG, WEBP. Maksimal 2MB. Biarkan kosong jika tidak ingin mengubah.</p>
                @error('image')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <x-admin-image-position-picker
                :value="$schoolPackage->image_position"
                :image-url="$schoolPackage->image && file_exists(public_path('images/packages/' . $schoolPackage->image)) ? asset('images/packages/' . $schoolPackage->image) : null"
            />

            {{-- Tombol Submit --}}
            <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.school-packages.index') }}"
                   class="px-5 py-2.5 rounded-xl text-sm font-semibold text-[#3D4337] hover:bg-[#F3F4EE] transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#1E3A2E] hover:bg-[#3E5A3F] active:bg-[#0F1F17] shadow-sm shadow-[#0F1F17]/10 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputPrice = document.getElementById('price_per_person');
        const inputOriginal = document.getElementById('original_price_per_person');
        const boxPreview = document.getElementById('discount-package-preview-box');
        const badgeDiscount = document.getElementById('preview-package-badge');
        const previewOriginal = document.getElementById('preview-package-original');
        const previewFinal = document.getElementById('preview-package-final');
        const previewSavings = document.getElementById('preview-package-savings');

        function updatePreview() {
            const price = parseFloat(inputPrice.value) || 0;
            const original = parseFloat(inputOriginal.value) || 0;

            if (original > price && price > 0) {
                const discount = Math.round(((original - price) / original) * 100);
                const savings = original - price;

                badgeDiscount.textContent = `HEMAT ${discount}%`;
                previewOriginal.textContent = `Rp ${original.toLocaleString('id-ID')}`;
                previewFinal.textContent = `Rp ${price.toLocaleString('id-ID')} /siswa`;
                previewSavings.textContent = `Hemat Rp ${savings.toLocaleString('id-ID')}/siswa`;
                boxPreview.classList.remove('hidden');
            } else {
                boxPreview.classList.add('hidden');
            }
        }

        inputPrice.addEventListener('input', updatePreview);
        inputOriginal.addEventListener('input', updatePreview);
    });
</script>
@endpush
@endsection
