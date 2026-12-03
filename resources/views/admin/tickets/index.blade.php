@extends('layouts.admin')

@section('title', 'Kelola Tiket Umum')

@section('content')
<div class="space-y-6">
    {{-- Header Section --}}
    <div class="bg-white p-6 rounded-2xl border border-[#C7CBB8] shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-[#0F1F17] tracking-tight">Kelola Tiket Umum</h1>
            <p class="text-xs text-[#6B7F67] mt-1">
                Daftar kategori tiket masuk reguler yang dapat dipesan oleh pengunjung umum.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.tickets.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-white bg-[#1E3A2E] hover:bg-[#3E5A3F] active:bg-[#0F1F17] shadow-sm shadow-[#0F1F17]/10 transition text-sm">
                <span>➕</span>
                <span>Tambah Tiket Baru</span>
            </a>
        </div>
    </div>

    {{-- Search & Per Page --}}
    <x-admin-search-bar
        :action="route('admin.tickets.index')"
        placeholder="Cari nama tiket atau deskripsi..."
        :search="$search"
        :per-page="$perPage"
    />

    {{-- Tabel Tiket --}}
    <div class="bg-white rounded-2xl border border-[#C7CBB8] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#3D4337]">
                <thead class="bg-[#F3F4EE] text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider border-b border-[#C7CBB8]">
                    <tr>
                        <th class="px-6 py-4">Foto</th>
                        <th class="px-6 py-4">Nama Tiket & Deskripsi</th>
                        <th class="px-6 py-4">Harga Tiket</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4">Total Pesanan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#C7CBB8]/60">
                    @forelse ($tickets as $ticket)
                        <tr class="hover:bg-[#F3F4EE]/70 transition">
                            {{-- Thumbnail Foto --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-14 h-14 rounded-xl bg-[#F3F4EE] border border-[#C7CBB8] overflow-hidden flex items-center justify-center text-xl">
                                    @if ($ticket->image && file_exists(public_path('images/tickets/' . $ticket->image)))
                                        <img src="{{ asset('images/tickets/' . $ticket->image) }}"
                                             alt="{{ $ticket->name }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <span>🎟️</span>
                                    @endif
                                </div>
                            </td>

                            {{-- Nama & Deskripsi --}}
                            <td class="px-6 py-4 max-w-xs">
                                <div class="font-bold text-[#0F1F17] text-sm">{{ $ticket->name }}</div>
                                <div class="text-xs text-[#6B7F67] line-clamp-2 mt-0.5">
                                    {{ $ticket->description }}
                                </div>
                            </td>

                            {{-- Harga & Diskon --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($ticket->hasDiscount())
                                    <div class="flex flex-col items-start gap-0.5">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-xs line-through text-[#6B7F67] font-semibold">
                                                Rp {{ number_format($ticket->original_price, 0, ',', '.') }}
                                            </span>
                                            <span class="px-1.5 py-0.5 rounded-md bg-rose-500 text-white text-[10px] font-black">
                                                -{{ $ticket->discount_percentage }}%
                                            </span>
                                        </div>
                                        <span class="font-black text-[#1E3A2E] text-sm">
                                            Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="font-bold text-[#1E3A2E]">
                                        Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </td>

                            {{-- Stok --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($ticket->stock > 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#C7CBB8]/35 text-[#1E3A2E] border border-[#C7CBB8]">
                                        {{ number_format($ticket->stock) }} tiket
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Habis
                                    </span>
                                @endif
                            </td>

                            {{-- Total Pesanan Menggunakan Tiket Ini --}}
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-[#6B7F67]">
                                {{ $ticket->order_details_count }} kali dipesan
                            </td>

                            {{-- Tombol Aksi --}}
                            <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                <a href="{{ route('admin.tickets.edit', $ticket) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-[#3D4337] bg-[#F3F4EE] hover:bg-stone-200 transition">
                                    ✏️ Edit
                                </a>

                                <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}" class="inline-block"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus tiket \'{{ $ticket->name }}\'? Tindakan ini tidak dapat dibatalkan.')">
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
                                Belum ada data tiket umum. Klik tombol "Tambah Tiket Baru" untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <x-admin-pagination :paginator="$tickets" />
    </div>
</div>
@endsection
