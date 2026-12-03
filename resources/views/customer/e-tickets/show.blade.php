@extends('layouts.app')

@section('title', 'E-Ticket ' . $eTicket->ticket_code . ' - The Nice Park Rumpin')

@section('content')
@php
    $isOrder = (bool) $eTicket->order;
    $owner = $isOrder ? $eTicket->order : $eTicket->schoolApplication;
    $user = $owner ? $owner->user : null;
    $visitDate = $owner ? $owner->visit_date : null;
@endphp

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    {{-- Breadcrumb & Aksi Atas --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('customer.e-tickets.index') }}" class="text-xs font-bold text-[#1E3A2E] hover:underline flex items-center gap-1">
            &larr; Kembali ke Daftar Tiket
        </a>

        <a href="{{ route('customer.e-tickets.print', $eTicket) }}"
           target="_blank"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold text-[#0F1F17] bg-[#FAFAF6] hover:bg-[#C7CBB8]/35 border border-[#C7CBB8] transition">
            <span>Cetak / Simpan PDF</span>
        </a>
    </div>

    {{-- Boarding Pass / E-Ticket Card --}}
    <div class="park-card overflow-hidden relative">
        {{-- Header Tiket --}}
        <div class="p-6 sm:p-8 {{ $isOrder ? 'bg-[#1E3A2E]' : 'bg-[#0F1F17]' }} text-[#FAFAF6] relative">
            <div class="flex items-start justify-between">
                <div class="space-y-1">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-[#C7CBB8] text-[#0F1F17] font-extrabold flex items-center justify-center text-xs">NP</span>
                        <span class="font-serif font-semibold text-lg tracking-tight">The Nice Park Rumpin</span>
                    </div>
                    <p class="text-xs text-[#C7CBB8]/85">E-Ticket Masuk Resmi Digital</p>
                </div>

                {{-- Status Tiket --}}
                <div>
                    @if ($eTicket->status === 'active')
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#C7CBB8] text-[#0F1F17]">
                            ● TIKET AKTIF
                        </span>
                    @elseif ($eTicket->status === 'used')
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#3D4337] text-[#C7CBB8]">
                            ✓ SUDAH DIGUNAKAN
                        </span>
                    @else
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-400 text-rose-950">
                            ✕ DIBATALKAN
                        </span>
                    @endif
                </div>
            </div>

            {{-- Kode Tiket Utama --}}
            <div class="mt-6 pt-4 border-t border-[#C7CBB8]/20 flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#C7CBB8]">Kode Tiket Resmi</span>
                    <div class="text-2xl sm:text-3xl font-mono font-bold text-[#FAFAF6] tracking-widest mt-0.5">
                        {{ $eTicket->ticket_code }}
                    </div>
                </div>
                <div class="text-xs text-[#C7CBB8]/80 font-mono">
                    Ref: {{ $isOrder ? '#ORD-' . str_pad($eTicket->order_id, 5, '0', STR_PAD_LEFT) : '#SCH-' . str_pad($eTicket->school_application_id, 5, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </div>

        {{-- Divider Gerigi Tiket (Visual Cutout) --}}
        <div class="relative flex items-center justify-between px-3 bg-[#FAFAF6]">
            <div class="w-6 h-6 -ml-6 bg-[#F3F4EE] rounded-full border-r border-[#C7CBB8]"></div>
            <div class="flex-grow border-b-2 border-dashed border-[#C7CBB8] mx-2"></div>
            <div class="w-6 h-6 -mr-6 bg-[#F3F4EE] rounded-full border-l border-[#C7CBB8]"></div>
        </div>

        {{-- Badan Tiket & QR Code --}}
        <div class="p-6 sm:p-8 space-y-6 bg-[#FAFAF6]">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-center">
                {{-- QR Code --}}
                <div class="sm:col-span-5 flex flex-col items-center justify-center p-4 bg-[#F3F4EE] rounded-2xl border border-[#C7CBB8] text-center">
                    <div data-qr-value="{{ $eTicket->ticket_code }}"
                         data-qr-size="280"
                         data-qr-img-class="w-36 h-36 rounded-lg bg-white p-2 border border-[#C7CBB8]"
                         class="flex items-center justify-center">
                        <div class="w-36 h-36 rounded-lg bg-white p-2 border border-[#C7CBB8] flex items-center justify-center text-[11px] text-[#6B7F67]">
                            Memuat QR...
                        </div>
                    </div>
                    <span class="text-[10px] font-mono text-[#6B7F67] mt-2 font-medium">Scan di pintu gerbang</span>
                    <a href="#"
                       data-qr-download="{{ $eTicket->ticket_code }}"
                       class="hidden mt-2.5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold text-[#1E3A2E] bg-[#FAFAF6] hover:bg-[#C7CBB8]/40 border border-[#C7CBB8] transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>Unduh QR (PNG)</span>
                    </a>
                </div>

                {{-- Informasi Kunjungan --}}
                <div class="sm:col-span-7 space-y-3.5 text-xs text-[#3D4337]">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-[#6B7F67] block tracking-wider">Nama Pengunjung / Lembaga</span>
                        <div class="font-bold text-[#0F1F17] text-sm mt-0.5">
                            @if ($isOrder)
                                {{ $user->name ?? 'Pengunjung Umum' }}
                            @else
                                {{ $eTicket->schoolApplication->school_name ?? '-' }}
                            @endif
                        </div>
                        @if (!$isOrder && $eTicket->schoolApplication)
                            <div class="text-[11px] text-[#6B7F67]">PJ: {{ $eTicket->schoolApplication->responsible_person }}</div>
                        @endif
                    </div>

                    <div>
                        <span class="text-[10px] uppercase font-bold text-[#6B7F67] block tracking-wider">Jadwal Kunjungan</span>
                        <div class="font-extrabold text-[#1E3A2E] text-base mt-0.5">
                            {{ $visitDate ? \Carbon\Carbon::parse($visitDate)->translatedFormat('l, d F Y') : '-' }}
                        </div>
                        <div class="text-[11px] text-[#6B7F67]">Jam Operasional: 08.00 - 17.00 WIB</div>
                    </div>

                    <div>
                        <span class="text-[10px] uppercase font-bold text-[#6B7F67] block tracking-wider">Kategori & Kuantitas</span>
                        @if ($isOrder && $eTicket->order)
                            <div class="space-y-1 mt-0.5 font-semibold text-[#0F1F17]">
                                @foreach ($eTicket->order->orderDetails as $det)
                                    <div>{{ $det->quantity }}x {{ $det->ticket->name ?? 'Tiket' }}</div>
                                @endforeach
                            </div>
                        @elseif ($eTicket->schoolApplication)
                            <div class="font-semibold text-[#0F1F17] mt-0.5">
                                {{ $eTicket->schoolApplication->schoolPackage->name }} ({{ $eTicket->schoolApplication->participant_count }} Siswa)
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Petunjuk Penggunaan --}}
            <div class="p-4 rounded-2xl bg-[#F3F4EE] border border-[#C7CBB8] text-[11px] text-[#3D4337] space-y-1">
                <span class="font-bold text-[#0F1F17] block">Petunjuk Masuk Wahana:</span>
                <p>1. Tunjukkan tiket digital ini di layar HP Anda atau cetak fisik pada lembar kertas kepada petugas di loket pintu gerbang.</p>
                <p>2. Petugas akan memindai QR Code untuk memverifikasi keabsahan e-ticket Anda.</p>
                <p>3. E-ticket berlaku satu kali masuk untuk jumlah orang yang tertera pada tiket.</p>
            </div>
        </div>

        {{-- Footer Tiket --}}
        <div class="px-6 py-4 bg-[#F3F4EE] border-t border-[#C7CBB8] text-center text-[11px] text-[#6B7F67]">
            Diterbitkan oleh Sistem Resmi Ticketing The Nice Park Rumpin pada {{ $eTicket->issued_at->format('d/m/Y H:i:s') }} WIB
        </div>
    </div>
</div>
@endsection
