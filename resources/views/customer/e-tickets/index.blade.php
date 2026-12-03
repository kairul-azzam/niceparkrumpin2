@extends('layouts.app')

@section('title', 'E-Ticket Saya - The Nice Park Rumpin')

@section('content')
<div class="park-shell py-10 space-y-6">
    {{-- Header --}}
    <div class="park-card p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#C7CBB8]/40 text-[#1E3A2E] border border-[#C7CBB8] mb-2.5">
                Tiket Resmi Digital
            </span>
            <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0F1F17] tracking-tight">E-Ticket Saya</h1>
            <p class="text-xs sm:text-sm text-[#3D4337]/85 mt-1">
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

                <div class="park-card overflow-hidden flex flex-col justify-between">
                    {{-- Header Tiket --}}
                    <div class="p-6 {{ $isOrder ? 'bg-[#1E3A2E]' : 'bg-[#0F1F17]' }} text-[#FAFAF6] flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#C7CBB8]">
                                {{ $isOrder ? 'Tiket Masuk Umum' : 'Paket Rombongan Sekolah' }}
                            </span>
                            <div class="font-mono font-bold text-xl tracking-wide text-[#FAFAF6] mt-0.5">
                                {{ $ticket->ticket_code }}
                            </div>
                        </div>

                        <div>
                            @if ($ticket->status === 'active')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#3E5A3F] text-[#FAFAF6]">
                                    ● Siap Digunakan
                                </span>
                            @elseif ($ticket->status === 'used')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#3D4337] text-[#C7CBB8]">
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
                                <span class="text-[#6B7F67] block font-medium">Jadwal Kunjungan:</span>
                                <span class="font-bold text-[#0F1F17] text-sm">
                                    {{ $visitDate ? \Carbon\Carbon::parse($visitDate)->translatedFormat('d M Y') : '-' }}
                                </span>
                            </div>

                            <div>
                                <span class="text-[#6B7F67] block font-medium">Diterbitkan Pada:</span>
                                <span class="font-semibold text-[#3D4337]">
                                    {{ $ticket->issued_at->format('d/m/Y H:i') }} WIB
                                </span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-[#C7CBB8]/60">
                            <span class="text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider block mb-1">Rincian:</span>
                            @if ($isOrder && $ticket->order)
                                <div class="space-y-0.5 text-xs text-[#3D4337]">
                                    @foreach ($ticket->order->orderDetails as $det)
                                        <div><span class="font-bold text-[#0F1F17]">{{ $det->quantity }}x</span> {{ $det->ticket->name ?? 'Tiket' }}</div>
                                    @endforeach
                                </div>
                            @elseif ($ticket->schoolApplication)
                                <div class="text-xs text-[#3D4337]">
                                    <div class="font-bold text-[#0F1F17]">{{ $ticket->schoolApplication->school_name }}</div>
                                    <div>{{ $ticket->schoolApplication->schoolPackage->name ?? 'Paket Sekolah' }} ({{ $ticket->schoolApplication->participant_count }} siswa)</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Footer Aksi --}}
                    <div class="p-4 bg-[#F3F4EE] border-t border-[#C7CBB8] flex items-center justify-between gap-3">
                        <a href="{{ route('customer.e-tickets.print', $ticket) }}"
                           target="_blank"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold text-[#3D4337] hover:bg-[#C7CBB8]/40 transition">
                            <span>Cetak PDF</span>
                        </a>

                        <a href="{{ route('customer.e-tickets.show', $ticket) }}"
                           class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full text-xs font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition">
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
        <div class="park-card p-12 text-center max-w-md mx-auto space-y-4">
            <div>
                <h3 class="font-serif text-lg font-semibold text-[#0F1F17]">Belum Ada E-Ticket yang Terbit</h3>
                <p class="text-xs text-[#6B7F67] mt-1.5">
                    E-ticket resmi akan otomatis terbit setelah pembayaran pesanan tiket umum atau paket sekolah berhasil diverifikasi.
                </p>
            </div>
            <a href="{{ route('tickets.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition text-xs">
                Pesan Tiket Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
