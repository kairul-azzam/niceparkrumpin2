@extends('layouts.admin')

@section('title', 'Tambah Gambar Fasilitas')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.facility-slides.index') }}" class="text-xs font-bold text-[#1E3A2E] hover:underline inline-flex items-center gap-1 mb-1.5">
            &larr; Kembali ke Slide Fasilitas
        </a>
        <h1 class="font-serif text-2xl font-semibold text-[#0F1F17] tracking-tight">Tambah Gambar Fasilitas</h1>
    </div>

    <div class="park-card p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.facility-slides.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="title" class="block text-sm font-semibold text-[#0F1F17] mb-1.5">
                    Judul Fasilitas <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title') }}"
                       required
                       placeholder="Contoh: Area Playland & Outbound"
                       class="park-input {{ $errors->has('title') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                @error('title')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="caption" class="block text-sm font-semibold text-[#0F1F17] mb-1.5">
                    Keterangan Singkat <span class="text-xs font-normal text-[#6B7F67]">(Opsional)</span>
                </label>
                <input type="text"
                       id="caption"
                       name="caption"
                       value="{{ old('caption') }}"
                       placeholder="Contoh: Wahana bermain anak yang aman di tengah rimbunnya pepohonan."
                       class="park-input {{ $errors->has('caption') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                @error('caption')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-semibold text-[#0F1F17] mb-1.5">
                    Foto Fasilitas (Disarankan Rasio Persegi 1:1) <span class="text-rose-500">*</span>
                </label>
                <input type="file"
                       id="image"
                       name="image"
                       accept="image/jpeg,image/png,image/jpg,image/webp"
                       required
                       class="park-input {{ $errors->has('image') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                <p class="mt-1.5 text-[11px] text-[#6B7F67]">Format: JPG, PNG, atau WEBP (maksimal 2MB). Gambar otomatis dipotong rapi berbentuk persegi.</p>
                @error('image')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-[#0F1F17] mb-1.5">
                        Urutan Tampil
                    </label>
                    <input type="number"
                           id="sort_order"
                           name="sort_order"
                           min="0"
                           value="{{ old('sort_order', 0) }}"
                           class="park-input">
                    <p class="mt-1 text-[11px] text-[#6B7F67]">Angka lebih kecil tampil lebih awal.</p>
                </div>

                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               {{ old('is_active', true) ? 'checked' : '' }}
                               class="rounded border-[#C7CBB8] text-[#1E3A2E] focus:ring-[#1E3A2E]">
                        <span class="text-sm font-semibold text-[#0F1F17]">Tampilkan di Beranda (Aktif)</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-[#C7CBB8]/60 flex items-center justify-end gap-3">
                <a href="{{ route('admin.facility-slides.index') }}"
                   class="px-5 py-2.5 rounded-full text-sm font-semibold text-[#3D4337] hover:bg-[#F3F4EE] transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-full text-sm font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition cursor-pointer">
                    Simpan Gambar Fasilitas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
