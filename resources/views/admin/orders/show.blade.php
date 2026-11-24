@extends('layouts.admin')

@section('title', 'Rincian Pesanan #ORD-' . str_pad($order->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline flex items-center gap-1 mb-1">
                &larr; Kembali ke Daftar Pesanan
            </a>
            <h1 class="text-xl font-black text-stone-900 tracking-tight">
                Rincian Pesanan #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
            </h1>
        </div>

        <div>
            @if ($order->status === 'paid')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                    ✓ Lunas (Paid)
                </span>
            @elseif ($order->status === 'pending')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                    ⏳ Menunggu Bayar
                </span>
            @elseif ($order->status === 'cancelled')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                    ✕ Dibatalkan
                </span>
            @elseif ($order->status === 'expired')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-stone-100 text-stone-700 border border-stone-200">
                    Kedaluwarsa
                </span>
            @endif
        </div>
    </div>

    {{-- Detail Card --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-xs p-6 sm:p-8 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pb-6 border-b border-stone-100 text-sm">
            <div>
                <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block mb-1">Data Pelanggan</span>
                <div class="font-bold text-stone-900 text-base">{{ $order->user->name ?? '-' }}</div>
                <div class="text-xs text-stone-500">{{ $order->user->email ?? '-' }}</div>
                <div class="text-xs text-stone-400 mt-1">Dipesan pada: {{ $order->created_at->format('d/m/Y H:i') }} WIB</div>
            </div>

            <div>
                <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block mb-1">Jadwal Kunjungan</span>
                <div class="font-extrabold text-emerald-800 text-base">
                    📅 {{ \Carbon\Carbon::parse($order->visit_date)->translatedFormat('l, d F Y') }}
                </div>
                <div class="text-xs text-stone-400 mt-1">Status E-Ticket: {{ $order->eTicket ? $order->eTicket->ticket_code . ' (' . $order->eTicket->status . ')' : 'Belum Terbit' }}</div>
            </div>
        </div>

        {{-- Tabel Tiket --}}
        <div>
            <h3 class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-3">Item Tiket Dipesan</h3>
            <div class="border border-stone-200 rounded-xl overflow-hidden">
                <table class="w-full text-left text-sm text-stone-600">
                    <thead class="bg-stone-50 text-[11px] font-bold text-stone-400 uppercase tracking-wider border-b border-stone-200">
                        <tr>
                            <th class="px-5 py-3">Nama Tiket</th>
                            <th class="px-5 py-3 text-right">Harga Snapshot</th>
                            <th class="px-5 py-3 text-center">Jumlah</th>
                            <th class="px-5 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach ($order->orderDetails as $det)
                            <tr>
                                <td class="px-5 py-3.5 font-bold text-stone-900">{{ $det->ticket->name ?? 'Tiket' }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">Rp {{ number_format($det->price, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-center font-bold text-stone-800 whitespace-nowrap">{{ $det->quantity }} lembar</td>
                                <td class="px-5 py-3.5 text-right font-extrabold text-stone-900 whitespace-nowrap">Rp {{ number_format($det->price * $det->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-stone-50 font-bold text-stone-900">
                        <tr>
                            <td colspan="3" class="px-5 py-3 text-right uppercase text-xs">Total Tagihan:</td>
                            <td class="px-5 py-3 text-right text-base font-black text-emerald-700 whitespace-nowrap">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Info Pembayaran Midtrans --}}
        @if ($order->payment)
            <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200 text-xs space-y-2">
                <span class="font-bold text-stone-700 uppercase tracking-wider block">Catatan Pembayaran:</span>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <span class="text-stone-400 block">Status:</span>
                        <span class="font-bold uppercase text-stone-800">{{ $order->payment->payment_status }}</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block">ID Transaksi Midtrans:</span>
                        <span class="font-mono text-stone-800">{{ $order->payment->transaction_id ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block">Metode Bayar:</span>
                        <span class="font-semibold text-stone-800">{{ $order->payment->payment_method ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block">Waktu Terbayar:</span>
                        <span class="font-semibold text-stone-800">{{ $order->payment->paid_at ? $order->payment->paid_at->format('d/m/Y H:i') : '-' }}</span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
