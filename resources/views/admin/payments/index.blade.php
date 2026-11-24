@extends('layouts.admin')

@section('title', 'Pemantauan Data Pembayaran')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-stone-900 tracking-tight">Data Pembayaran Transaksi</h1>
            <p class="text-xs text-stone-500 mt-1">
                Pantau seluruh catatan pembayaran uang masuk dari transaksi tiket umum dan paket sekolah melalui Midtrans.
            </p>
        </div>
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200">
                Total: {{ $payments->total() }} Transaksi
            </span>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-2">
        <a href="{{ route('admin.payments.index') }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ !$status ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            Semua Pembayaran
        </a>
        <a href="{{ route('admin.payments.index', ['status' => 'success']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'success' ? 'bg-emerald-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ✓ Sukses / Lunas
        </a>
        <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'pending' ? 'bg-amber-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ⏳ Menunggu
        </a>
        <a href="{{ route('admin.payments.index', ['status' => 'failed']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'failed' ? 'bg-rose-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ✕ Gagal / Ditolak
        </a>
        <a href="{{ route('admin.payments.index', ['status' => 'expired']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'expired' ? 'bg-stone-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            Kedaluwarsa
        </a>
    </div>

    {{-- Tabel Pembayaran --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-stone-600">
                <thead class="bg-stone-50 text-[11px] font-bold text-stone-400 uppercase tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="px-6 py-4">ID Transaksi & Waktu</th>
                        <th class="px-6 py-4">Tipe Transaksi</th>
                        <th class="px-6 py-4">Pelanggan / Lembaga</th>
                        <th class="px-6 py-4">Metode Bayar</th>
                        <th class="px-6 py-4">Jumlah Tagihan</th>
                        <th class="px-6 py-4">Status Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($payments as $payment)
                        @php
                            $isOrder = (bool) $payment->order;
                            $user = $isOrder ? ($payment->order->user ?? null) : ($payment->schoolApplication->user ?? null);
                        @endphp
                        <tr class="hover:bg-stone-50/70 transition">
                            {{-- ID Transaksi --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-mono font-bold text-stone-900 text-xs">
                                    {{ $payment->transaction_id ?? 'Belum ada TRX ID' }}
                                </div>
                                <div class="text-[11px] text-stone-400">
                                    {{ $payment->created_at->format('d/m/Y H:i') }}
                                </div>
                            </td>

                            {{-- Tipe Transaksi --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($isOrder)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        🎟️ Tiket Umum (#ORD-{{ $payment->order_id }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-teal-50 text-teal-800 border border-teal-200">
                                        🎒 Paket Sekolah (#SCH-{{ $payment->school_application_id }})
                                    </span>
                                @endif
                            </td>

                            {{-- Pelanggan --}}
                            <td class="px-6 py-4">
                                <div class="font-bold text-stone-900 text-sm">
                                    @if ($isOrder)
                                        {{ $user->name ?? '-' }}
                                    @else
                                        {{ $payment->schoolApplication->school_name ?? ($user->name ?? '-') }}
                                    @endif
                                </div>
                                <div class="text-xs text-stone-500">{{ $user->email ?? '-' }}</div>
                            </td>

                            {{-- Metode Bayar --}}
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-stone-700">
                                <span class="capitalize font-medium">{{ str_replace('_', ' ', $payment->payment_method ?? 'Midtrans') }}</span>
                                @if ($payment->paid_at)
                                    <div class="text-[10px] text-stone-400">Bayar: {{ $payment->paid_at->format('d/m/y H:i') }}</div>
                                @endif
                            </td>

                            {{-- Jumlah Uang --}}
                            <td class="px-6 py-4 whitespace-nowrap font-black text-emerald-700">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            {{-- Status Pembayaran --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($payment->payment_status === 'success')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ✓ Sukses (Success)
                                    </span>
                                @elseif ($payment->payment_status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        ⏳ Menunggu
                                    </span>
                                @elseif ($payment->payment_status === 'failed')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        ✕ Gagal / Batal
                                    </span>
                                @elseif ($payment->payment_status === 'expired')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-600 border border-stone-200">
                                        Kedaluwarsa
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-stone-400 text-sm">
                                Tidak ada data pembayaran yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($payments->hasPages())
            <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
