@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan Admin')

@section('content')
<div class="space-y-8">
    {{-- Header Banner --}}
    <div class="park-card p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#C7CBB8]/40 text-[#1E3A2E] border border-[#C7CBB8] mb-2.5">
                Panel Administrator
            </span>
            <h1 class="font-serif text-2xl font-semibold text-[#0F1F17] tracking-tight">Ringkasan Operasional & Pendapatan</h1>
            <p class="text-xs sm:text-sm text-[#3D4337]/85 mt-1">
                Pantau performa penjualan tiket, peninjauan pengajuan sekolah, dan arus kas pembayaran Midtrans secara realtime.
            </p>
        </div>
        <div>
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold bg-[#1E3A2E] text-[#C7CBB8]">
                <span class="w-2 h-2 rounded-full bg-[#C7CBB8] animate-pulse"></span>
                Sistem Online & Siap Melayani
            </span>
        </div>
    </div>

    {{-- Kartu Metrik Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Total Pendapatan --}}
        <div class="bg-[#1E3A2E] text-[#FAFAF6] p-6 rounded-3xl border border-[#3E5A3F]/40 space-y-2">
            <span class="text-[11px] font-bold text-[#C7CBB8] uppercase tracking-wider block">Total Pendapatan Terverifikasi</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#FAFAF6]">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-[#C7CBB8]/80 pt-1">
                Dari seluruh transaksi lunas (Paid)
            </p>
        </div>

        {{-- Pesanan Tiket Umum --}}
        <div class="park-card p-6 space-y-2">
            <span class="text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider block">Pesanan Tiket Umum</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#0F1F17]">
                {{ number_format($totalOrders) }} <span class="text-xs font-normal text-[#6B7F67]">pesanan</span>
            </div>
            <div class="text-xs text-[#3D4337] flex items-center gap-2 pt-1">
                <span class="font-bold text-[#1E3A2E]">{{ $paidOrders }} lunas</span> &bull;
                <span class="font-bold text-amber-700">{{ $pendingOrders }} menunggu</span>
            </div>
        </div>

        {{-- Pengajuan Sekolah --}}
        <div class="park-card p-6 space-y-2">
            <span class="text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider block">Pengajuan Paket Sekolah</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#0F1F17]">
                {{ number_format($totalSchoolApps) }} <span class="text-xs font-normal text-[#6B7F67]">pengajuan</span>
            </div>
            <div class="text-xs text-[#3D4337] flex items-center gap-2 pt-1">
                <span class="font-bold text-amber-700">{{ $pendingSchoolApps }} perlu ditinjau</span> &bull;
                <span class="font-bold text-[#1E3A2E]">{{ $approvedSchoolApps }} disetujui</span>
            </div>
        </div>

        {{-- E-Ticket Terbit --}}
        <div class="park-card p-6 space-y-2">
            <span class="text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider block">E-Ticket Diterbitkan</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#1E3A2E]">
                {{ number_format($totalETickets) }} <span class="text-xs font-normal text-[#6B7F67]">tiket</span>
            </div>
            <div class="text-xs text-[#3D4337] pt-1">
                <span class="font-bold text-[#3E5A3F]">{{ $activeETickets }} tiket siap dipakai</span>
            </div>
        </div>
    </div>

    {{-- Grid 2 Kolom: Pesanan Terbaru & Pengajuan Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- 5 Pesanan Tiket Terbaru --}}
        <div class="park-card p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#C7CBB8]/60">
                <h3 class="font-serif font-semibold text-[#0F1F17] text-base">
                    Pesanan Tiket Masuk Terbaru
                </h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#1E3A2E] hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-[#C7CBB8]/50 text-xs">
                @forelse ($recentOrders as $ro)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-bold text-[#0F1F17]">
                                #ORD-{{ str_pad($ro->id, 5, '0', STR_PAD_LEFT) }} &bull; {{ $ro->user->name ?? '-' }}
                            </div>
                            <div class="text-[11px] text-[#6B7F67] mt-0.5">
                                Kunjungan: {{ \Carbon\Carbon::parse($ro->visit_date)->format('d/m/Y') }} &bull; Rp {{ number_format($ro->total_price, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="text-right">
                            @if ($ro->status === 'paid')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#C7CBB8]/45 text-[#1E3A2E] border border-[#6B7F67]/40">Lunas</span>
                            @elseif ($ro->status === 'pending')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Pending</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#F3F4EE] text-[#6B7F67]">{{ $ro->status }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-[#6B7F67]">Belum ada transaksi pesanan tiket.</div>
                @endforelse
            </div>
        </div>

        {{-- 5 Pengajuan Sekolah Terbaru --}}
        <div class="park-card p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#C7CBB8]/60">
                <h3 class="font-serif font-semibold text-[#0F1F17] text-base">
                    Pengajuan Sekolah Terbaru
                </h3>
                <a href="{{ route('admin.school-applications.index') }}" class="text-xs font-bold text-[#1E3A2E] hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-[#C7CBB8]/50 text-xs">
                @forelse ($recentSchoolApps as $rsa)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-bold text-[#0F1F17]">{{ $rsa->school_name }}</div>
                            <div class="text-[11px] text-[#6B7F67] mt-0.5">
                                {{ $rsa->schoolPackage->name ?? '-' }} ({{ $rsa->participant_count }} siswa)
                            </div>
                        </div>
                        <div class="text-right">
                            @if ($rsa->status === 'pending')
                                <a href="{{ route('admin.school-applications.show', $rsa) }}"
                                   class="px-3 py-1 rounded-full text-[10px] font-bold bg-[#1E3A2E] text-[#FAFAF6] hover:bg-[#3E5A3F] transition">
                                    Tinjau
                                </a>
                            @elseif ($rsa->status === 'approved')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#C7CBB8]/45 text-[#1E3A2E] border border-[#6B7F67]/40">Disetujui</span>
                            @elseif ($rsa->status === 'paid')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#1E3A2E] text-[#FAFAF6]">Lunas</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-[#6B7F67]">Belum ada pengajuan kunjungan sekolah.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
