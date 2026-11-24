@extends('layouts.app')

@section('title', 'E-Ticket ' . $eTicket->ticket_code . ' - The Nice Park Rumpin')

@section('content')
@php
    $isOrder = (bool) $eTicket->order;
    $owner = $isOrder ? $eTicket->order : $eTicket->schoolApplication;
    $user = $owner ? $owner->user : null;
    $visitDate = $owner ? $owner->visit_date : null;
    $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=" . urlencode($eTicket->ticket_code);
@endphp

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    {{-- Breadcrumb & Aksi Atas --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('customer.e-tickets.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline flex items-center gap-1">
            &larr; Kembali ke Daftar Tiket
        </a>

        <a href="{{ route('customer.e-tickets.print', $eTicket) }}"
           target="_blank"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-stone-800 bg-white hover:bg-stone-100 border border-stone-200 shadow-xs transition">
            <span>🖨️</span>
            <span>Cetak / Simpan PDF</span>
        </a>
    </div>

    {{-- Boarding Pass / E-Ticket Card --}}
    <div class="bg-white rounded-3xl border border-stone-200 shadow-xl overflow-hidden relative">
        {{-- Header Tiket --}}
        <div class="p-6 sm:p-8 bg-gradient-to-r {{ $isOrder ? 'from-emerald-800 via-emerald-900 to-emerald-950' : 'from-teal-800 via-teal-900 to-teal-950' }} text-white relative">
            <div class="flex items-start justify-between">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-emerald-500 text-white font-extrabold flex items-center justify-center text-xs">NP</span>
                        <span class="font-extrabold text-base tracking-tight">The Nice Park Rumpin</span>
                    </div>
                    <p class="text-xs text-emerald-200/90">E-Ticket Masuk Resmi Digital</p>
                </div>

                {{-- Status Tiket --}}
                <div>
                    @if ($eTicket->status === 'active')
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-400 text-emerald-950 shadow-sm">
                            ● TIKET AKTIF
                        </span>
                    @elseif ($eTicket->status === 'used')
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-stone-300 text-stone-800 shadow-sm">
                            ✓ SUDAH DIGUNAKAN
                        </span>
                    @else
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-400 text-rose-950 shadow-sm">
                            ✕ DIBATALKAN
                        </span>
                    @endif
                </div>
            </div>

            {{-- Kode Tiket Utama --}}
            <div class="mt-6 pt-4 border-t border-white/10 flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-300">Kode Tiket Resmi</span>
                    <div class="text-2xl sm:text-3xl font-mono font-black text-white tracking-widest mt-0.5">
                        {{ $eTicket->ticket_code }}
                    </div>
                </div>
                <div class="text-xs text-emerald-200/80 font-mono">
                    Ref: {{ $isOrder ? '#ORD-' . str_pad($eTicket->order_id, 5, '0', STR_PAD_LEFT) : '#SCH-' . str_pad($eTicket->school_application_id, 5, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </div>

        {{-- Divider Gerigi Tiket (Visual Cutout) --}}
        <div class="relative flex items-center justify-between px-3 bg-white">
            <div class="w-6 h-6 -ml-6 bg-stone-50 rounded-full border-r border-stone-200"></div>
            <div class="flex-grow border-b-2 border-dashed border-stone-200 mx-2"></div>
            <div class="w-6 h-6 -mr-6 bg-stone-50 rounded-full border-l border-stone-200"></div>
        </div>

        {{-- Badan Tiket & QR Code --}}
        <div class="p-6 sm:p-8 space-y-6 bg-white">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-center">
                {{-- QR Code --}}
                <div class="sm:col-span-5 flex flex-col items-center justify-center p-4 bg-stone-50 rounded-2xl border border-stone-200/80 text-center">
                    <img src="{{ $qrUrl }}"
                         alt="QR Code {{ $eTicket->ticket_code }}"
                         class="w-36 h-36 rounded-lg bg-white p-2 border border-stone-200 shadow-2xs">
                    <span class="text-[10px] font-mono text-stone-500 mt-2 font-medium">Scan di pintu gerbang</span>
                </div>

                {{-- Informasi Kunjungan --}}
                <div class="sm:col-span-7 space-y-3.5 text-xs text-stone-600">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-stone-400 block tracking-wider">Nama Pengunjung / Lembaga</span>
                        <div class="font-extrabold text-stone-900 text-sm mt-0.5">
                            @if ($isOrder)
                                {{ $user->name ?? 'Pengunjung Umum' }}
                            @else
                                {{ $eTicket->schoolApplication->school_name ?? '-' }}
                            @endif
                        </div>
                        @if (!$isOrder && $eTicket->schoolApplication)
                            <div class="text-[11px] text-stone-500">PJ: {{ $eTicket->schoolApplication->responsible_person }}</div>
                        @endif
                    </div>

                    <div>
                        <span class="text-[10px] uppercase font-bold text-stone-400 block tracking-wider">Jadwal Kunjungan</span>
                        <div class="font-black text-emerald-800 text-base mt-0.5">
                            📅 {{ $visitDate ? \Carbon\Carbon::parse($visitDate)->translatedFormat('l, d F Y') : '-' }}
                        </div>
                        <div class="text-[11px] text-stone-400">Jam Operasional: 08.00 - 17.00 WIB</div>
                    </div>

                    <div>
                        <span class="text-[10px] uppercase font-bold text-stone-400 block tracking-wider">Kategori & Kuantitas</span>
                        @if ($isOrder && $eTicket->order)
                            <div class="space-y-1 mt-0.5 font-semibold text-stone-800">
                                @foreach ($eTicket->order->orderDetails as $det)
                                    <div>{{ $det->quantity }}x {{ $det->ticket->name ?? 'Tiket' }}</div>
                                @endforeach
                            </div>
                        @elseif ($eTicket->schoolApplication)
                            <div class="font-semibold text-stone-800 mt-0.5">
                                {{ $eTicket->schoolApplication->schoolPackage->name }} ({{ $eTicket->schoolApplication->participant_count }} Siswa)
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Petunjuk Penggunaan --}}
            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 text-[11px] text-stone-500 space-y-1">
                <span class="font-bold text-stone-700 block">📌 Petunjuk Masuk Wahana:</span>
                <p>1. Tunjukkan tiket digital ini di layar HP Anda atau cetak fisik pada lembar kertas kepada petugas di loket pintu gerbang.</p>
                <p>2. Petugas akan memindai QR Code untuk memverifikasi keabsahan e-ticket Anda.</p>
                <p>3. E-ticket berlaku satu kali masuk untuk jumlah orang yang tertera pada tiket.</p>
            </div>
        </div>

        {{-- Footer Tiket --}}
        <div class="px-6 py-4 bg-stone-100 border-t border-stone-200 text-center text-[11px] text-stone-400">
            Diterbitkan oleh Sistem Resmi Ticketing The Nice Park Rumpin pada {{ $eTicket->issued_at->format('d/m/Y H:i:s') }} WIB
        </div>
    </div>
</div>
@endsection
