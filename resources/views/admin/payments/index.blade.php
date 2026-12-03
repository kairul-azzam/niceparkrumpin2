@extends('layouts.admin')

@section('title', 'Pemantauan Data Pembayaran')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-white p-6 rounded-2xl border border-[#C7CBB8] shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-[#0F1F17] tracking-tight">Data Pembayaran Transaksi</h1>
            <p class="text-xs text-[#6B7F67] mt-1">
                Pantau seluruh catatan pembayaran uang masuk dari transaksi tiket umum dan paket sekolah melalui Midtrans.
            </p>
        </div>
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#F3F4EE] text-[#3D4337] border border-[#C7CBB8]">
                Total: {{ $payments->total() }} Transaksi
            </span>
        </div>
    </div>

    {{-- Filter Tabs & Search --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @php $baseQuery = array_filter(['search' => $search, 'per_page' => $perPage !== 10 ? $perPage : null]); @endphp
            <a href="{{ route('admin.payments.index', $baseQuery) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ !$status ? 'bg-stone-900 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                Semua Pembayaran
            </a>
            <a href="{{ route('admin.payments.index', array_merge($baseQuery, ['status' => 'success'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'success' ? 'bg-[#1E3A2E] text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ✓ Sukses / Lunas
            </a>
            <a href="{{ route('admin.payments.index', array_merge($baseQuery, ['status' => 'pending'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'pending' ? 'bg-amber-600 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ⏳ Menunggu
            </a>
            <a href="{{ route('admin.payments.index', array_merge($baseQuery, ['status' => 'failed'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'failed' ? 'bg-rose-600 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ✕ Gagal / Ditolak
            </a>
            <a href="{{ route('admin.payments.index', array_merge($baseQuery, ['status' => 'expired'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'expired' ? 'bg-stone-600 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                Kedaluwarsa
            </a>
        </div>

        <div class="w-full lg:w-[28rem]">
            <x-admin-search-bar
                :action="route('admin.payments.index')"
                placeholder="Cari ID transaksi, metode bayar, atau nama..."
                :search="$search"
                :status="$status"
                :per-page="$perPage"
                :reset-url="route('admin.payments.index', array_filter(['status' => $status]))"
            />
        </div>
    </div>

    {{-- Tabel Pembayaran --}}
    <div class="bg-white rounded-2xl border border-[#C7CBB8] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#3D4337]">
                <thead class="bg-[#F3F4EE] text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider border-b border-[#C7CBB8]">
                    <tr>
                        <th class="px-6 py-4">ID Transaksi & Waktu</th>
                        <th class="px-6 py-4">Tipe Transaksi</th>
                        <th class="px-6 py-4">Pelanggan / Lembaga</th>
                        <th class="px-6 py-4">Metode Bayar</th>
                        <th class="px-6 py-4">Jumlah Tagihan</th>
                        <th class="px-6 py-4">Status Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#C7CBB8]/60">
                    @forelse ($payments as $payment)
                        @php
                            $isOrder = (bool) $payment->order;
                            $user = $isOrder ? ($payment->order->user ?? null) : ($payment->schoolApplication->user ?? null);
                        @endphp
                        <tr class="hover:bg-[#F3F4EE]/70 transition">
                            {{-- ID Transaksi --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-mono font-bold text-[#0F1F17] text-xs">
                                    {{ $payment->transaction_id ?? 'Belum ada TRX ID' }}
                                </div>
                                <div class="text-[11px] text-[#6B7F67]">
                                    {{ $payment->created_at->format('d/m/Y H:i') }}
                                </div>
                            </td>

                            {{-- Tipe Transaksi --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($isOrder)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-[#C7CBB8]/35 text-[#1E3A2E] border border-[#C7CBB8]">
                                        🎟️ Tiket Umum (#ORD-{{ $payment->order_id }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-[#C7CBB8]/40 text-[#1E3A2E] border border-[#C7CBB8]">
                                        🎒 Paket Sekolah (#SCH-{{ $payment->school_application_id }})
                                    </span>
                                @endif
                            </td>

                            {{-- Pelanggan --}}
                            <td class="px-6 py-4">
                                <div class="font-bold text-[#0F1F17] text-sm">
                                    @if ($isOrder)
                                        {{ $user->name ?? '-' }}
                                    @else
                                        {{ $payment->schoolApplication->school_name ?? ($user->name ?? '-') }}
                                    @endif
                                </div>
                                <div class="text-xs text-[#6B7F67]">{{ $user->email ?? '-' }}</div>
                            </td>

                            {{-- Metode Bayar --}}
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-[#3D4337]">
                                <span class="capitalize font-medium">{{ str_replace('_', ' ', $payment->payment_method ?? 'Midtrans') }}</span>
                                @if ($payment->paid_at)
                                    <div class="text-[10px] text-[#6B7F67]">Bayar: {{ $payment->paid_at->format('d/m/y H:i') }}</div>
                                @endif
                            </td>

                            {{-- Jumlah Uang --}}
                            <td class="px-6 py-4 whitespace-nowrap font-black text-[#1E3A2E]">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            {{-- Status Pembayaran --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($payment->payment_status === 'success')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#C7CBB8]/35 text-[#1E3A2E] border border-[#C7CBB8]">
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
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F3F4EE] text-[#3D4337] border border-[#C7CBB8]">
                                        Kedaluwarsa
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#6B7F67] text-sm">
                                Tidak ada data pembayaran yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin-pagination :paginator="$payments" />
    </div>
</div>
@endsection
