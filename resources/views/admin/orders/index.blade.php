@extends('layouts.admin')

@section('title', 'Data Pesanan Tiket Pelanggan')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-stone-900 tracking-tight">Data Pesanan Tiket Umum</h1>
            <p class="text-xs text-stone-500 mt-1">
                Pantau seluruh transaksi pemesanan tiket masuk umum oleh pengunjung The Nice Park Rumpin.
            </p>
        </div>
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200">
                Total: {{ $orders->total() }} Pesanan
            </span>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-2">
        <a href="{{ route('admin.orders.index') }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ !$status ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            Semua Pesanan
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'paid']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'paid' ? 'bg-emerald-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ✓ Lunas (Paid)
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'pending' ? 'bg-amber-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ⏳ Menunggu Bayar
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'cancelled' ? 'bg-rose-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ✕ Batal
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'expired']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'expired' ? 'bg-stone-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            Kedaluwarsa
        </a>
    </div>

    {{-- Tabel Pesanan --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-stone-600">
                <thead class="bg-stone-50 text-[11px] font-bold text-stone-400 uppercase tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="px-6 py-4">Invoice & Tanggal</th>
                        <th class="px-6 py-4">Data Pelanggan</th>
                        <th class="px-6 py-4">Jadwal Kunjungan</th>
                        <th class="px-6 py-4">Rincian Tiket</th>
                        <th class="px-6 py-4">Total Tagihan</th>
                        <th class="px-6 py-4">Status Pesanan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-extrabold text-stone-900 text-sm">
                                    #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="text-[11px] text-stone-400">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-bold text-stone-900 text-sm">{{ $order->user->name ?? '-' }}</div>
                                <div class="text-xs text-stone-500">{{ $order->user->email ?? '-' }}</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-stone-800 text-xs">
                                    📅 {{ \Carbon\Carbon::parse($order->visit_date)->translatedFormat('d M Y') }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="space-y-0.5 text-xs">
                                    @foreach ($order->orderDetails as $det)
                                        <div>
                                            <span class="font-semibold text-stone-800">{{ $det->quantity }}x</span>
                                            {{ $det->ticket->name ?? 'Tiket' }}
                                        </div>
                                    @endforeach
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-black text-emerald-700">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($order->status === 'paid')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Lunas (Paid)
                                    </span>
                                @elseif ($order->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Menunggu Bayar
                                    </span>
                                @elseif ($order->status === 'cancelled')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Dibatalkan
                                    </span>
                                @elseif ($order->status === 'expired')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-600 border border-stone-200">
                                        Kedaluwarsa
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-stone-700 bg-stone-100 hover:bg-stone-200 transition">
                                    🔍 Rincian
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-stone-400 text-sm">
                                Tidak ada data pesanan tiket dengan filter status yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
