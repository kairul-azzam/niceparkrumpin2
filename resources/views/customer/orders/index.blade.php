@extends('layouts.app')

@section('title', 'Riwayat Pesanan Tiket Saya - The Nice Park Rumpin')

@section('content')
<div class="park-shell py-10 space-y-6">
    {{-- Header --}}
    <div class="park-card p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0F1F17] tracking-tight">Riwayat Pesanan Tiket</h1>
            <p class="text-xs sm:text-sm text-[#3D4337]/85 mt-1">
                Pantau seluruh pesanan tiket masuk umum, status pembayaran, dan akses e-ticket Anda.
            </p>
        </div>
        <div>
            <a href="{{ route('customer.orders.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition text-sm">
                <span>+</span>
                <span>Pesan Tiket Baru</span>
            </a>
        </div>
    </div>

    {{-- Daftar Pesanan --}}
    @if ($orders->count() > 0)
        <div class="park-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#3D4337]">
                    <thead class="bg-[#F3F4EE] text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider border-b border-[#C7CBB8]">
                        <tr>
                            <th class="px-6 py-4">Nomor Pesanan</th>
                            <th class="px-6 py-4">Jadwal Kunjungan</th>
                            <th class="px-6 py-4">Rincian Tiket</th>
                            <th class="px-6 py-4">Total Tagihan</th>
                            <th class="px-6 py-4">Status Pesanan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#C7CBB8]/60">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-[#F3F4EE]/60 transition">
                                {{-- Nomor Invoice --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-extrabold text-[#0F1F17] text-sm">
                                        #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                    </div>
                                    <div class="text-[11px] text-[#6B7F67]">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </td>

                                {{-- Tanggal Kunjungan --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-[#0F1F17] text-xs sm:text-sm">
                                        {{ \Carbon\Carbon::parse($order->visit_date)->translatedFormat('d M Y') }}
                                    </div>
                                </td>

                                {{-- Rincian Tiket --}}
                                <td class="px-6 py-4">
                                    <div class="space-y-0.5 text-xs">
                                        @foreach ($order->orderDetails as $detail)
                                            <div>
                                                <span class="font-semibold text-[#0F1F17]">{{ $detail->quantity }}x</span>
                                                <span class="text-[#3D4337]">{{ $detail->ticket->name ?? 'Tiket' }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                {{-- Total Harga --}}
                                <td class="px-6 py-4 whitespace-nowrap font-extrabold text-[#1E3A2E]">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($order->status === 'pending')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            Menunggu Bayar
                                        </span>
                                    @elseif ($order->status === 'paid')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#C7CBB8]/45 text-[#1E3A2E] border border-[#6B7F67]/40">
                                            Lunas
                                        </span>
                                    @elseif ($order->status === 'cancelled')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Batal
                                        </span>
                                    @elseif ($order->status === 'expired')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#F3F4EE] text-[#6B7F67] border border-[#C7CBB8]">
                                            Kedaluwarsa
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                    <a href="{{ route('customer.orders.show', $order) }}"
                                       class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold transition {{ $order->status === 'pending' ? 'bg-[#1E3A2E] text-[#FAFAF6] hover:bg-[#3E5A3F]' : 'bg-[#F3F4EE] text-[#3D4337] border border-[#C7CBB8] hover:bg-[#C7CBB8]/40' }}">
                                        {{ $order->status === 'pending' ? 'Bayar / Detail' : 'Lihat Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="px-6 py-4 border-t border-[#C7CBB8] bg-[#F3F4EE]">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="park-card p-12 text-center max-w-md mx-auto space-y-4">
            <div>
                <h3 class="font-serif text-lg font-semibold text-[#0F1F17]">Belum Ada Pesanan Tiket</h3>
                <p class="text-xs text-[#6B7F67] mt-1.5">Anda belum pernah melakukan pemesanan tiket masuk umum.</p>
            </div>
            <a href="{{ route('customer.orders.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition text-xs">
                Pesan Tiket Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
