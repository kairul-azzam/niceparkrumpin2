@extends('layouts.admin')

@section('title', 'Data E-Ticket Terbit')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-stone-900 tracking-tight">Data E-Ticket Resmi</h1>
            <p class="text-xs text-stone-500 mt-1">
                Seluruh tiket elektronik yang telah terbit setelah pembayaran terverifikasi. Petugas gerbang dapat memvalidasi tiket masuk di sini.
            </p>
        </div>
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200">
                Total: {{ $eTickets->total() }} Tiket Terbit
            </span>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-2">
        <a href="{{ route('admin.e-tickets.index') }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ !$status ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            Semua E-Ticket
        </a>
        <a href="{{ route('admin.e-tickets.index', ['status' => 'active']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'active' ? 'bg-emerald-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ● Aktif (Siap Pakai)
        </a>
        <a href="{{ route('admin.e-tickets.index', ['status' => 'used']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'used' ? 'bg-stone-700 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ✓ Sudah Digunakan (Used)
        </a>
        <a href="{{ route('admin.e-tickets.index', ['status' => 'cancelled']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'cancelled' ? 'bg-rose-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ✕ Dibatalkan
        </a>
    </div>

    {{-- Tabel E-Ticket --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-stone-600">
                <thead class="bg-stone-50 text-[11px] font-bold text-stone-400 uppercase tracking-wider border-b border-stone-200">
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
                <tbody class="divide-y divide-stone-200">
                    @forelse ($eTickets as $ticket)
                        @php
                            $isOrder = (bool) $ticket->order;
                            $owner = $isOrder ? $ticket->order : $ticket->schoolApplication;
                            $user = $owner ? $owner->user : null;
                            $visitDate = $owner ? $owner->visit_date : null;
                        @endphp
                        <tr class="hover:bg-stone-50/70 transition">
                            {{-- Kode Tiket --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-mono font-black text-stone-900 text-sm tracking-wider">
                                    {{ $ticket->ticket_code }}
                                </div>
                                <div class="text-[10px] text-stone-400">
                                    {{ $isOrder ? 'Ref #ORD-' . $ticket->order_id : 'Ref #SCH-' . $ticket->school_application_id }}
                                </div>
                            </td>

                            {{-- Tipe Kunjungan --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($isOrder)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        🎟️ Umum
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-teal-50 text-teal-800 border border-teal-200">
                                        🎒 Sekolah
                                    </span>
                                @endif
                            </td>

                            {{-- Pemegang Tiket --}}
                            <td class="px-6 py-4">
                                <div class="font-bold text-stone-900 text-sm">
                                    @if ($isOrder)
                                        {{ $user->name ?? '-' }}
                                    @else
                                        {{ $ticket->schoolApplication->school_name ?? '-' }}
                                    @endif
                                </div>
                                <div class="text-xs text-stone-500">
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
                                <div class="font-bold text-stone-800 text-xs">
                                    📅 {{ $visitDate ? \Carbon\Carbon::parse($visitDate)->translatedFormat('d M Y') : '-' }}
                                </div>
                            </td>

                            {{-- Waktu Diterbitkan --}}
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-stone-500">
                                {{ $ticket->issued_at->format('d/m/Y H:i') }}
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($ticket->status === 'active')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ● Aktif
                                    </span>
                                @elseif ($ticket->status === 'used')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200">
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
                                                class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition">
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
                                                class="px-3 py-1.5 rounded-lg text-[11px] font-semibold text-stone-600 bg-stone-100 hover:bg-stone-200 transition">
                                            Reset ke Aktif
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-stone-400 text-sm">
                                Belum ada E-Ticket dengan status yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($eTickets->hasPages())
            <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                {{ $eTickets->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
