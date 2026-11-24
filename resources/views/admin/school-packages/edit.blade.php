@extends('layouts.admin')

@section('title', 'Edit Paket Sekolah - ' . $schoolPackage->name)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.school-packages.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline flex items-center gap-1 mb-1">
                &larr; Kembali ke Daftar Paket
            </a>
            <h1 class="text-xl font-black text-stone-900 tracking-tight">Edit Paket Sekolah</h1>
        </div>
    </div>

    {{-- Form Edit Paket --}}
    <div class="bg-white p-8 rounded-2xl border border-stone-200 shadow-xs">
        <form method="POST" action="{{ route('admin.school-packages.update', $schoolPackage) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama Paket --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-stone-700 mb-1.5">
                    Nama Paket Kunjungan <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $schoolPackage->name) }}"
                       required
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition">
                @error('name')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi Paket --}}
            <div>
                <label for="description" class="block text-sm font-semibold text-stone-700 mb-1.5">
                    Deskripsi & Fasilitas Paket <span class="text-rose-500">*</span>
                </label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          required
                          class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('description') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition">{{ old('description', $schoolPackage->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Harga & Minimal Peserta --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="price_per_person" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Harga Per Siswa/Peserta (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           id="price_per_person"
                           name="price_per_person"
                           value="{{ old('price_per_person', (int)$schoolPackage->price_per_person) }}"
                           required
                           min="0"
                           step="1000"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('price_per_person') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition">
                    @error('price_per_person')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="minimum_participants" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Minimal Jumlah Peserta (Siswa) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           id="minimum_participants"
                           name="minimum_participants"
                           value="{{ old('minimum_participants', $schoolPackage->minimum_participants) }}"
                           required
                           min="1"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('minimum_participants') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition">
                    @error('minimum_participants')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Preview & Ganti Gambar --}}
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">
                    Foto / Gambar Paket
                </label>

                @if ($schoolPackage->image && file_exists(public_path('images/packages/' . $schoolPackage->image)))
                    <div class="mb-3 flex items-center gap-3 p-3 bg-stone-50 rounded-xl border border-stone-200">
                        <img src="{{ asset('images/packages/' . $schoolPackage->image) }}"
                             alt="{{ $schoolPackage->name }}"
                             class="w-16 h-16 object-cover rounded-lg border border-stone-200">
                        <div class="text-xs text-stone-600">
                            <span class="font-semibold text-stone-800">Gambar saat ini:</span> {{ $schoolPackage->image }}<br>
                            <span class="text-stone-400">Pilih berkas baru jika ingin mengganti gambar.</span>
                        </div>
                    </div>
                @endif

                <input type="file"
                       id="image"
                       name="image"
                       accept="image/png,image/jpeg,image/webp"
                       class="block w-full text-xs text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                <p class="mt-1.5 text-[11px] text-stone-400">Format: JPG, PNG, WEBP. Maksimal 2MB. Biarkan kosong jika tidak ingin mengubah.</p>
                @error('image')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Submit --}}
            <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.school-packages.index') }}"
                   class="px-5 py-2.5 rounded-xl text-sm font-semibold text-stone-700 hover:bg-stone-100 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 shadow-sm shadow-emerald-200 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
