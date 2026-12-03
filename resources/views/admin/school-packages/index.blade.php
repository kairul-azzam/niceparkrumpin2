@extends('layouts.admin')

@section('title', 'Kelola Paket Kunjungan Sekolah')

@section('content')
<div class="space-y-6">
    {{-- Header Section --}}
    <div class="bg-white p-6 rounded-2xl border border-[#C7CBB8] shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-[#0F1F17] tracking-tight">Kelola Paket Kunjungan Sekolah</h1>
            <p class="text-xs text-[#6B7F67] mt-1">
                Paket wisata edukasi dan outbound khusus untuk rombongan sekolah (TK, SD, SMP, SMA).
            </p>
        </div>
        <div>
            <a href="{{ route('admin.school-packages.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-white bg-[#1E3A2E] hover:bg-[#3E5A3F] active:bg-[#0F1F17] shadow-sm shadow-[#0F1F17]/10 transition text-sm">
                <span>➕</span>
                <span>Tambah Paket Baru</span>
            </a>
        </div>
    </div>

    {{-- Search & Per Page --}}
    <x-admin-search-bar
        :action="route('admin.school-packages.index')"
        placeholder="Cari nama paket sekolah atau deskripsi..."
        :search="$search"
        :per-page="$perPage"
    />

    {{-- Tabel Paket Sekolah --}}
    <div class="bg-white rounded-2xl border border-[#C7CBB8] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#3D4337]">
                <thead class="bg-[#F3F4EE] text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider border-b border-[#C7CBB8]">
                    <tr>
                        <th class="px-6 py-4">Foto</th>
                        <th class="px-6 py-4">Nama Paket & Deskripsi</th>
                        <th class="px-6 py-4">Harga / Peserta</th>
                        <th class="px-6 py-4">Minimal Peserta</th>
                        <th class="px-6 py-4">Total Pengajuan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#C7CBB8]/60">
                    @forelse ($packages as $package)
                        <tr class="hover:bg-[#F3F4EE]/70 transition">
                            {{-- Thumbnail Foto --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-14 h-14 rounded-xl bg-[#F3F4EE] border border-[#C7CBB8] overflow-hidden flex items-center justify-center text-xl">
                                    @if ($package->image && file_exists(public_path('images/packages/' . $package->image)))
                                        <img src="{{ asset('images/packages/' . $package->image) }}"
                                             alt="{{ $package->name }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <span>🎒</span>
                                    @endif
                                </div>
                            </td>

                            {{-- Nama & Deskripsi --}}
                            <td class="px-6 py-4 max-w-xs">
                                <div class="font-bold text-[#0F1F17] text-sm">{{ $package->name }}</div>
                                <div class="text-xs text-[#6B7F67] line-clamp-2 mt-0.5">
                                    {{ $package->description }}
                                </div>
                            </td>

                            {{-- Harga Per Orang & Diskon --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($package->hasDiscount())
                                    <div class="flex flex-col items-start gap-0.5">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-xs line-through text-[#6B7F67] font-semibold">
                                                Rp {{ number_format($package->original_price_per_person, 0, ',', '.') }}
                                            </span>
                                            <span class="px-1.5 py-0.5 rounded-md bg-rose-500 text-white text-[10px] font-black">
                                                -{{ $package->discount_percentage }}%
                                            </span>
                                        </div>
                                        <div class="font-black text-[#1E3A2E] text-sm">
                                            Rp {{ number_format($package->price_per_person, 0, ',', '.') }}
                                            <span class="text-[11px] font-normal text-[#6B7F67]">/siswa</span>
                                        </div>
                                    </div>
                                @else
                                    <span class="font-bold text-[#1E3A2E]">
                                        Rp {{ number_format($package->price_per_person, 0, ',', '.') }}
                                        <span class="text-[11px] font-normal text-[#6B7F67]">/orang</span>
                                    </span>
                                @endif
                            </td>

                            {{-- Minimal Peserta --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F3F4EE] text-[#3D4337] border border-[#C7CBB8]">
                                    Min. {{ $package->minimum_participants }} siswa
                                </span>
                            </td>

                            {{-- Total Pengajuan Menggunakan Paket Ini --}}
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-[#6B7F67]">
                                {{ $package->school_applications_count }} sekolah mengajukan
                            </td>

                            {{-- Tombol Aksi --}}
                            <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                <a href="{{ route('admin.school-packages.edit', $package) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-[#3D4337] bg-[#F3F4EE] hover:bg-stone-200 transition">
                                    ✏️ Edit
                                </a>

                                <form method="POST" action="{{ route('admin.school-packages.destroy', $package) }}" class="inline-block"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket \'{{ $package->name }}\'? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#6B7F67] text-sm">
                                Belum ada data paket kunjungan sekolah. Klik tombol "Tambah Paket Baru" untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <x-admin-pagination :paginator="$packages" />
    </div>
</div>
@endsection
