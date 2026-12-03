@extends('layouts.admin')

@section('title', 'Data E-Ticket Terbit')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-white p-6 rounded-2xl border border-[#C7CBB8] shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-[#0F1F17] tracking-tight">Data E-Ticket Resmi</h1>
            <p class="text-xs text-[#6B7F67] mt-1">
                Seluruh tiket elektronik yang telah terbit setelah pembayaran terverifikasi. Petugas gerbang dapat memvalidasi tiket masuk di sini.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#F3F4EE] text-[#3D4337] border border-[#C7CBB8]">
                Total: {{ $eTickets->total() }} Tiket Terbit
            </span>
            <a href="{{ route('admin.e-tickets.scan') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
                <span>Scan QR Tiket</span>
            </a>
        </div>
    </div>

    {{-- Filter Tabs & Search --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @php $baseQuery = array_filter(['search' => $search, 'per_page' => $perPage !== 10 ? $perPage : null]); @endphp
            <a href="{{ route('admin.e-tickets.index', $baseQuery) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ !$status ? 'bg-stone-900 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                Semua E-Ticket
            </a>
            <a href="{{ route('admin.e-tickets.index', array_merge($baseQuery, ['status' => 'active'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'active' ? 'bg-[#1E3A2E] text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ● Aktif (Siap Pakai)
            </a>
            <a href="{{ route('admin.e-tickets.index', array_merge($baseQuery, ['status' => 'used'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'used' ? 'bg-stone-700 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ✓ Sudah Digunakan (Used)
            </a>
            <a href="{{ route('admin.e-tickets.index', array_merge($baseQuery, ['status' => 'cancelled'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'cancelled' ? 'bg-rose-600 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ✕ Dibatalkan
            </a>
        </div>

        <div class="w-full lg:w-[28rem]">
            <x-admin-search-bar
                :action="route('admin.e-tickets.index')"
                placeholder="Cari kode tiket (NPR-...), nama pemegang, atau sekolah..."
                :search="$search"
                :status="$status"
                :per-page="$perPage"
                :reset-url="route('admin.e-tickets.index', array_filter(['status' => $status]))"
            />
        </div>
    </div>

    {{-- Tabel E-Ticket --}}
    <div class="bg-white rounded-2xl border border-[#C7CBB8] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#3D4337]">
                <thead class="bg-[#F3F4EE] text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider border-b border-[#C7CBB8]">
                    <tr>
                        <th class="px-6 py-4">Kode Tiket</th>
                        <th class="px-6 py-4">Tipe Kunjungan</th>
                        <th class="px-6 py-4">Pemegang Tiket / Lembaga</th>
                        <th class="px-6 py-4">Jadwal Kunjungan</th>
                        <th class="px-6 py-4">Waktu Diterbitkan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Validasi Masuk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#C7CBB8]/60">
                    @forelse ($eTickets as $ticket)
                        @php
                            $isOrder = (bool) $ticket->order;
                            $owner = $isOrder ? $ticket->order : $ticket->schoolApplication;
                            $user = $owner ? $owner->user : null;
                            $visitDate = $owner ? $owner->visit_date : null;
                        @endphp
                        <tr class="hover:bg-[#F3F4EE]/70 transition">
                            {{-- Kode Tiket --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-mono font-black text-[#0F1F17] text-sm tracking-wider">
                                    {{ $ticket->ticket_code }}
                                </div>
                                <div class="text-[10px] text-[#6B7F67]">
                                    {{ $isOrder ? 'Ref #ORD-' . $ticket->order_id : 'Ref #SCH-' . $ticket->school_application_id }}
                                </div>
                            </td>

                            {{-- Tipe Kunjungan --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($isOrder)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-[#C7CBB8]/35 text-[#1E3A2E] border border-[#C7CBB8]">
                                        🎟️ Umum
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-[#C7CBB8]/40 text-[#1E3A2E] border border-[#C7CBB8]">
                                        🎒 Sekolah
                                    </span>
                                @endif
                            </td>

                            {{-- Pemegang Tiket --}}
                            <td class="px-6 py-4">
                                <div class="font-bold text-[#0F1F17] text-sm">
                                    @if ($isOrder)
                                        {{ $user->name ?? '-' }}
                                    @else
                                        {{ $ticket->schoolApplication->school_name ?? '-' }}
                                    @endif
                                </div>
                                <div class="text-xs text-[#6B7F67]">
                                    @if ($isOrder && $ticket->order)
                                        @foreach ($ticket->order->orderDetails as $det)
                                            <span>{{ $det->quantity }}x {{ $det->ticket->name ?? 'Tiket' }}@if(!$loop->last), @endif</span>
                                        @endforeach
                                    @elseif ($ticket->schoolApplication)
                                        <span>{{ $ticket->schoolApplication->participant_count }} siswa ({{ $ticket->schoolApplication->schoolPackage->name ?? '-' }})</span>
                                    @endif
                                </div>
                            </td>

                            {{-- Jadwal Kunjungan --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-[#0F1F17] text-xs">
                                    📅 {{ $visitDate ? \Carbon\Carbon::parse($visitDate)->translatedFormat('d M Y') : '-' }}
                                </div>
                            </td>

                            {{-- Waktu Diterbitkan --}}
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-[#6B7F67]">
                                {{ $ticket->issued_at->format('d/m/Y H:i') }}
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($ticket->status === 'active')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#C7CBB8]/35 text-[#1E3A2E] border border-[#C7CBB8]">
                                        ● Aktif
                                    </span>
                                @elseif ($ticket->status === 'used')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F3F4EE] text-[#3D4337] border border-[#C7CBB8]">
                                        ✓ Sudah Masuk (Used)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        ✕ Dibatalkan
                                    </span>
                                @endif
                            </td>

                            {{-- Validasi Gerbang --}}
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                @if ($ticket->status === 'active')
                                    <form method="POST" action="{{ route('admin.e-tickets.update-status', $ticket) }}" class="inline-block"
                                          onsubmit="return confirm('Validasi tiket {{ $ticket->ticket_code }}? Tiket akan ditandai SUDAH DIGUNAKAN untuk masuk gerbang.')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="used">
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-[#1E3A2E] hover:bg-[#3E5A3F] transition">
                                            ✓ Check-in Gerbang
                                        </button>
                                    </form>
                                @elseif ($ticket->status === 'used')
                                    <form method="POST" action="{{ route('admin.e-tickets.update-status', $ticket) }}" class="inline-block"
                                          onsubmit="return confirm('Kembalikan status tiket {{ $ticket->ticket_code }} menjadi AKTIF?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="active">
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg text-[11px] font-semibold text-[#3D4337] bg-[#F3F4EE] hover:bg-stone-200 transition">
                                            Reset ke Aktif
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-[#6B7F67] text-sm">
                                Belum ada E-Ticket dengan status yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin-pagination :paginator="$eTickets" />
    </div>
</div>
@endsection
