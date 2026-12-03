@extends('layouts.admin')

@section('title', 'Kelola Slide Fasilitas Beranda')

@section('content')
<div class="space-y-6">
    {{-- Header Section --}}
    <div class="park-card p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-serif text-xl sm:text-2xl font-semibold text-[#0F1F17] tracking-tight">Kelola Slide Fasilitas Beranda</h1>
            <p class="text-xs text-[#6B7F67] mt-1">
                Gambar fasilitas berformat persegi yang tampil otomatis pada bagian "Kenapa The Nice Park" di halaman beranda.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.facility-slides.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition text-sm">
                <span>+</span>
                <span>Tambah Gambar Fasilitas</span>
            </a>
        </div>
    </div>

    {{-- Search & Per Page --}}
    <x-admin-search-bar
        :action="route('admin.facility-slides.index')"
        placeholder="Cari judul atau keterangan slide..."
        :search="$search"
        :per-page="$perPage"
    />

    {{-- Grid / Tabel Slide Fasilitas --}}
    @if ($slides->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($slides as $slide)
                <div class="park-card overflow-hidden flex flex-col justify-between">
                    <div class="relative aspect-square bg-[#C7CBB8]/30 overflow-hidden">
                        @if ($slide->image && file_exists(public_path('images/facilities/' . $slide->image)))
                            <img src="{{ asset('images/facilities/' . $slide->image) }}"
                                 alt="{{ $slide->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-xs text-[#6B7F67]">
                                Gambar tidak ditemukan
                            </div>
                        @endif

                        <div class="absolute top-3 left-3 flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#0F1F17]/85 text-[#C7CBB8]">
                                Urutan #{{ $slide->sort_order }}
                            </span>
                        </div>

                        <div class="absolute top-3 right-3">
                            @if ($slide->is_active)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#1E3A2E] text-[#FAFAF6]">
                                    Aktif
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#3D4337] text-[#C7CBB8]">
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 flex-grow flex flex-col justify-between gap-4">
                        <div>
                            <h3 class="font-serif font-semibold text-base text-[#0F1F17]">{{ $slide->title }}</h3>
                            @if ($slide->caption)
                                <p class="text-xs text-[#3D4337]/85 mt-1 line-clamp-2">{{ $slide->caption }}</p>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-[#C7CBB8]/60 flex items-center justify-end gap-2">
                            <a href="{{ route('admin.facility-slides.edit', $slide) }}"
                               class="px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#1E3A2E] bg-[#C7CBB8]/40 hover:bg-[#C7CBB8]/70 transition">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.facility-slides.destroy', $slide) }}"
                                  onsubmit="return confirm('Hapus gambar fasilitas ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6 bg-white rounded-2xl border border-[#C7CBB8] overflow-hidden">
            <x-admin-pagination :paginator="$slides" />
        </div>
    @else
        <div class="park-card p-12 text-center max-w-lg mx-auto space-y-4">
            <div>
                <h3 class="font-serif text-lg font-semibold text-[#0F1F17]">Belum Ada Gambar Fasilitas</h3>
                <p class="text-xs text-[#6B7F67] mt-1.5">
                    Tambahkan foto-foto fasilitas (seperti playland, area satwa, gazebo, atau taman edukasi) agar tampil sebagai slide otomatis di halaman beranda.
                </p>
            </div>
            <a href="{{ route('admin.facility-slides.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition text-xs">
                Tambah Gambar Pertama
            </a>
        </div>
    @endif
</div>
@endsection
