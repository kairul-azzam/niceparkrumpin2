@extends('layouts.app')

@section('title', 'Riwayat Pesanan Tiket Saya - The Nice Park Rumpin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    {{-- Header --}}
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-stone-900 tracking-tight">Riwayat Pesanan Tiket</h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Pantau seluruh pesanan tiket masuk umum, status pembayaran, dan akses e-ticket Anda.
            </p>
        </div>
        <div>
            <a href="{{ route('customer.orders.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm shadow-emerald-200 transition text-sm">
                <span>➕</span>
                <span>Pesan Tiket Baru</span>
            </a>
        </div>
    </div>

    {{-- Daftar Pesanan --}}
    @if ($orders->count() > 0)
        <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-stone-600">
                    <thead class="bg-stone-50 text-[11px] font-bold text-stone-400 uppercase tracking-wider border-b border-stone-200">
                        <tr>
                            <th class="px-6 py-4">Nomor Pesanan</th>
                            <th class="px-6 py-4">Jadwal Kunjungan</th>
                            <th class="px-6 py-4">Rincian Tiket</th>
                            <th class="px-6 py-4">Total Tagihan</th>
                            <th class="px-6 py-4">Status Pesanan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-stone-50/70 transition">
                                {{-- Nomor Invoice --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-extrabold text-stone-900 text-sm">
                                        #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                    </div>
                                    <div class="text-[11px] text-stone-400">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </td>

                                {{-- Tanggal Kunjungan --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-stone-800 text-xs sm:text-sm">
                                        📅 {{ \Carbon\Carbon::parse($order->visit_date)->translatedFormat('d M Y') }}
                                    </div>
                                </td>

                                {{-- Rincian Tiket --}}
                                <td class="px-6 py-4">
                                    <div class="space-y-0.5 text-xs">
                                        @foreach ($order->orderDetails as $detail)
                                            <div>
                                                <span class="font-semibold text-stone-800">{{ $detail->quantity }}x</span>
                                                <span class="text-stone-600">{{ $detail->ticket->name ?? 'Tiket' }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                {{-- Total Harga --}}
                                <td class="px-6 py-4 whitespace-nowrap font-black text-emerald-700">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($order->status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            Menunggu Bayar
                                        </span>
                                    @elseif ($order->status === 'paid')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Lunas
                                        </span>
                                    @elseif ($order->status === 'cancelled')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Batal
                                        </span>
                                    @elseif ($order->status === 'expired')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-600 border border-stone-200">
                                            Kedaluwarsa
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                    <a href="{{ route('customer.orders.show', $order) }}"
                                       class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $order->status === 'pending' ? 'bg-emerald-600 text-white hover:bg-emerald-700 shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' }}">
                                        {{ $order->status === 'pending' ? 'Bayar / Detail' : 'Lihat Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-3xl border border-stone-200 p-12 text-center max-w-md mx-auto space-y-4">
            <span class="text-6xl block">🛒</span>
            <div>
                <h3 class="text-base font-bold text-stone-900">Belum Ada Pesanan Tiket</h3>
                <p class="text-xs text-stone-500 mt-1">Anda belum pernah melakukan pemesanan tiket masuk umum.</p>
            </div>
            <a href="{{ route('customer.orders.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition text-xs">
                Pesan Tiket Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
