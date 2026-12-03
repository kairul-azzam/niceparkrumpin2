@extends('layouts.admin')

@section('title', 'Data Pesanan Tiket Pelanggan')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-white p-6 rounded-2xl border border-[#C7CBB8] shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-[#0F1F17] tracking-tight">Data Pesanan Tiket Umum</h1>
            <p class="text-xs text-[#6B7F67] mt-1">
                Pantau seluruh transaksi pemesanan tiket masuk umum oleh pengunjung The Nice Park Rumpin.
            </p>
        </div>
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#F3F4EE] text-[#3D4337] border border-[#C7CBB8]">
                Total: {{ $orders->total() }} Pesanan
            </span>
        </div>
    </div>

    {{-- Filter Tabs & Search --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @php $baseQuery = array_filter(['search' => $search, 'per_page' => $perPage !== 10 ? $perPage : null]); @endphp
            <a href="{{ route('admin.orders.index', $baseQuery) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ !$status ? 'bg-stone-900 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                Semua Pesanan
            </a>
            <a href="{{ route('admin.orders.index', array_merge($baseQuery, ['status' => 'paid'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'paid' ? 'bg-[#1E3A2E] text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ✓ Lunas (Paid)
            </a>
            <a href="{{ route('admin.orders.index', array_merge($baseQuery, ['status' => 'pending'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'pending' ? 'bg-amber-600 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ⏳ Menunggu Bayar
            </a>
            <a href="{{ route('admin.orders.index', array_merge($baseQuery, ['status' => 'cancelled'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'cancelled' ? 'bg-rose-600 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ✕ Batal
            </a>
            <a href="{{ route('admin.orders.index', array_merge($baseQuery, ['status' => 'expired'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'expired' ? 'bg-stone-600 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                Kedaluwarsa
            </a>
        </div>

        <div class="w-full lg:w-[28rem]">
            <x-admin-search-bar
                :action="route('admin.orders.index')"
                placeholder="Cari no. order, nama/email pelanggan, atau kode tiket..."
                :search="$search"
                :status="$status"
                :per-page="$perPage"
                :reset-url="route('admin.orders.index', array_filter(['status' => $status]))"
            />
        </div>
    </div>

    {{-- Tabel Pesanan --}}
    <div class="bg-white rounded-2xl border border-[#C7CBB8] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#3D4337]">
                <thead class="bg-[#F3F4EE] text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider border-b border-[#C7CBB8]">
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
                <tbody class="divide-y divide-[#C7CBB8]/60">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-[#F3F4EE]/70 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-extrabold text-[#0F1F17] text-sm">
                                    #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="text-[11px] text-[#6B7F67]">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-bold text-[#0F1F17] text-sm">{{ $order->user->name ?? '-' }}</div>
                                <div class="text-xs text-[#6B7F67]">{{ $order->user->email ?? '-' }}</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-[#0F1F17] text-xs">
                                    📅 {{ \Carbon\Carbon::parse($order->visit_date)->translatedFormat('d M Y') }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="space-y-0.5 text-xs">
                                    @foreach ($order->orderDetails as $det)
                                        <div>
                                            <span class="font-semibold text-[#0F1F17]">{{ $det->quantity }}x</span>
                                            {{ $det->ticket->name ?? 'Tiket' }}
                                        </div>
                                    @endforeach
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-black text-[#1E3A2E]">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($order->status === 'paid')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#C7CBB8]/35 text-[#1E3A2E] border border-[#C7CBB8]">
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
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F3F4EE] text-[#3D4337] border border-[#C7CBB8]">
                                        Kedaluwarsa
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-[#3D4337] bg-[#F3F4EE] hover:bg-stone-200 transition">
                                    🔍 Rincian
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-[#6B7F67] text-sm">
                                Tidak ada data pesanan tiket dengan filter status yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin-pagination :paginator="$orders" />
    </div>
</div>
@endsection
