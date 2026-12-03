@extends('layouts.admin')

@section('title', 'Edit Gambar Fasilitas')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.facility-slides.index') }}" class="text-xs font-bold text-[#1E3A2E] hover:underline inline-flex items-center gap-1 mb-1.5">
            &larr; Kembali ke Slide Fasilitas
        </a>
        <h1 class="font-serif text-2xl font-semibold text-[#0F1F17] tracking-tight">Edit Gambar Fasilitas</h1>
    </div>

    <div class="park-card p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.facility-slides.update', $facilitySlide) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-semibold text-[#0F1F17] mb-1.5">
                    Judul Fasilitas <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title', $facilitySlide->title) }}"
                       required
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
                       value="{{ old('caption', $facilitySlide->caption) }}"
                       class="park-input {{ $errors->has('caption') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                @error('caption')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#0F1F17] mb-1.5">Foto Saat Ini</label>
                <div class="w-36 aspect-square rounded-2xl overflow-hidden border border-[#C7CBB8] bg-[#F3F4EE] mb-3">
                    @if ($facilitySlide->image && file_exists(public_path('images/facilities/' . $facilitySlide->image)))
                        <img src="{{ asset('images/facilities/' . $facilitySlide->image) }}"
                             alt="{{ $facilitySlide->title }}"
                             class="w-full h-full object-cover">
                    @endif
                </div>

                <label for="image" class="block text-sm font-semibold text-[#0F1F17] mb-1.5">
                    Ganti Foto <span class="text-xs font-normal text-[#6B7F67]">(Kosongkan jika tidak ingin mengganti)</span>
                </label>
                <input type="file"
                       id="image"
                       name="image"
                       accept="image/jpeg,image/png,image/jpg,image/webp"
                       class="park-input {{ $errors->has('image') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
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
                           value="{{ old('sort_order', $facilitySlide->sort_order) }}"
                           class="park-input">
                </div>

                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               {{ old('is_active', $facilitySlide->is_active) ? 'checked' : '' }}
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
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
