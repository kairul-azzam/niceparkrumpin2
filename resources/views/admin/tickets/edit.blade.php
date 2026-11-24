@extends('layouts.admin')

@section('title', 'Edit Tiket - ' . $ticket->name)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.tickets.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline flex items-center gap-1 mb-1">
                &larr; Kembali ke Daftar Tiket
            </a>
            <h1 class="text-xl font-black text-stone-900 tracking-tight">Edit Data Tiket</h1>
        </div>
    </div>

    {{-- Form Edit Tiket --}}
    <div class="bg-white p-8 rounded-2xl border border-stone-200 shadow-xs">
        <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama Tiket --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-stone-700 mb-1.5">
                    Nama Kategori Tiket <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $ticket->name) }}"
                       required
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition">
                @error('name')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi Tiket --}}
            <div>
                <label for="description" class="block text-sm font-semibold text-stone-700 mb-1.5">
                    Deskripsi Lengkap <span class="text-rose-500">*</span>
                </label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          required
                          class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('description') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition">{{ old('description', $ticket->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Harga & Stok --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="price" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Harga Tiket (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           id="price"
                           name="price"
                           value="{{ old('price', (int)$ticket->price) }}"
                           required
                           min="0"
                           step="1000"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('price') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition">
                    @error('price')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Jumlah Stok Tersedia <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           id="stock"
                           name="stock"
                           value="{{ old('stock', $ticket->stock) }}"
                           required
                           min="0"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('stock') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition">
                    @error('stock')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Preview & Ganti Gambar --}}
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">
                    Foto / Gambar Tiket
                </label>

                @if ($ticket->image && file_exists(public_path('images/tickets/' . $ticket->image)))
                    <div class="mb-3 flex items-center gap-3 p-3 bg-stone-50 rounded-xl border border-stone-200">
                        <img src="{{ asset('images/tickets/' . $ticket->image) }}"
                             alt="{{ $ticket->name }}"
                             class="w-16 h-16 object-cover rounded-lg border border-stone-200">
                        <div class="text-xs text-stone-600">
                            <span class="font-semibold text-stone-800">Gambar saat ini:</span> {{ $ticket->image }}<br>
                            <span class="text-stone-400">Pilih gambar baru di bawah jika ingin menggantinya.</span>
                        </div>
                    </div>
                @endif

                <input type="file"
                       id="image"
                       name="image"
                       accept="image/png,image/jpeg,image/webp"
                       class="block w-full text-xs text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                <p class="mt-1.5 text-[11px] text-stone-400">Format: JPG, PNG, WEBP. Maks 2MB. Biarkan kosong jika tidak ingin mengubah gambar.</p>
                @error('image')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Submit --}}
            <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.tickets.index') }}"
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
