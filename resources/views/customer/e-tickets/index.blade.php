@extends('layouts.app')

@section('title', 'E-Ticket Saya - The Nice Park Rumpin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    {{-- Header --}}
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 mb-2">
                🎟️ Tiket Resmi Digital
            </span>
            <h1 class="text-2xl sm:text-3xl font-black text-stone-900 tracking-tight">E-Ticket Saya</h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Daftar tiket elektronik yang telah terbit setelah pembayaran terverifikasi. Tunjukkan kode QR atau cetak tiket ini saat memasuki area taman.
            </p>
        </div>
    </div>

    {{-- Daftar E-Ticket --}}
    @if ($eTickets->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($eTickets as $ticket)
                @php
                    $isOrder = (bool) $ticket->order;
                    $owner = $isOrder ? $ticket->order : $ticket->schoolApplication;
                    $visitDate = $owner ? $owner->visit_date : null;
                @endphp

                <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                    {{-- Header Tiket --}}
                    <div class="p-6 bg-gradient-to-r {{ $isOrder ? 'from-emerald-900 to-emerald-950' : 'from-teal-900 to-teal-950' }} text-white flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider {{ $isOrder ? 'text-emerald-300' : 'text-teal-300' }}">
                                {{ $isOrder ? 'Tiket Masuk Umum' : 'Paket Rombongan Sekolah' }}
                            </span>
                            <div class="font-black text-xl tracking-tight text-white mt-0.5">
                                {{ $ticket->ticket_code }}
                            </div>
                        </div>

                        <div>
                            @if ($ticket->status === 'active')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                                    ● Siap Digunakan
                                </span>
                            @elseif ($ticket->status === 'used')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-stone-500/20 text-stone-300 border border-stone-500/40">
                                    ✓ Sudah Digunakan
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-500/40">
                                    ✕ Dibatalkan
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Isi Tiket --}}
                    <div class="p-6 space-y-4 flex-grow">
                        <div class="grid grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="text-stone-400 block font-medium">Jadwal Kunjungan:</span>
                                <span class="font-bold text-stone-800 text-sm">
                                    📅 {{ $visitDate ? \Carbon\Carbon::parse($visitDate)->translatedFormat('d M Y') : '-' }}
                                </span>
                            </div>

                            <div>
                                <span class="text-stone-400 block font-medium">Diterbitkan Pada:</span>
                                <span class="font-semibold text-stone-700">
                                    {{ $ticket->issued_at->format('d/m/Y H:i') }} WIB
                                </span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-stone-100">
                            <span class="text-[11px] font-medium text-stone-400 uppercase tracking-wider block mb-1">Rincian:</span>
                            @if ($isOrder && $ticket->order)
                                <div class="space-y-0.5 text-xs text-stone-700">
                                    @foreach ($ticket->order->orderDetails as $det)
                                        <div><span class="font-bold text-stone-900">{{ $det->quantity }}x</span> {{ $det->ticket->name ?? 'Tiket' }}</div>
                                    @endforeach
                                </div>
                            @elseif ($ticket->schoolApplication)
                                <div class="text-xs text-stone-700">
                                    <div class="font-bold text-stone-900">{{ $ticket->schoolApplication->school_name }}</div>
                                    <div>{{ $ticket->schoolApplication->schoolPackage->name ?? 'Paket Sekolah' }} ({{ $ticket->schoolApplication->participant_count }} siswa)</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Footer Aksi --}}
                    <div class="p-4 bg-stone-50 border-t border-stone-100 flex items-center justify-between gap-3">
                        <a href="{{ route('customer.e-tickets.print', $ticket) }}"
                           target="_blank"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-stone-700 hover:bg-stone-200 transition">
                            <span>🖨️</span>
                            <span>Cetak PDF</span>
                        </a>

                        <a href="{{ route('customer.e-tickets.show', $ticket) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-xs transition">
                            <span>Buka E-Ticket</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($eTickets->hasPages())
            <div class="mt-6">
                {{ $eTickets->links() }}
            </div>
        @endif
    @else
        <div class="bg-white rounded-3xl border border-stone-200 p-12 text-center max-w-md mx-auto space-y-4">
            <span class="text-6xl block">🎫</span>
            <div>
                <h3 class="text-base font-bold text-stone-900">Belum Ada E-Ticket yang Terbit</h3>
                <p class="text-xs text-stone-500 mt-1">
                    E-ticket resmi akan otomatis terbit setelah pembayaran pesanan tiket umum atau paket sekolah berhasil diverifikasi.
                </p>
            </div>
            <a href="{{ route('tickets.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition text-xs">
                Pesan Tiket Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
