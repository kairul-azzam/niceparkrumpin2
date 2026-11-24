@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan Admin')

@section('content')
<div class="space-y-8">
    {{-- Header Banner --}}
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 mb-2">
                🛡️ Panel Administrator
            </span>
            <h1 class="text-2xl font-black text-stone-900 tracking-tight">Ringkasan Operasional & Pendapatan</h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Pantau performa penjualan tiket, peninjauan pengajuan sekolah, dan arus kas pembayaran Midtrans secara realtime.
            </p>
        </div>
        <div>
            <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Sistem Online & Siap Melayani
            </span>
        </div>
    </div>

    {{-- Kartu Metrik Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Total Pendapatan --}}
        <div class="bg-gradient-to-br from-emerald-900 to-emerald-950 text-white p-6 rounded-3xl shadow-md space-y-2">
            <span class="text-[11px] font-bold text-emerald-300 uppercase tracking-wider block">Total Pendapatan Terverifikasi</span>
            <div class="text-2xl sm:text-3xl font-black text-white">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-emerald-200/80 pt-1">
                Dari seluruh transaksi lunas (Paid)
            </p>
        </div>

        {{-- Pesanan Tiket Umum --}}
        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-xs space-y-2">
            <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Pesanan Tiket Umum</span>
            <div class="text-2xl sm:text-3xl font-black text-stone-900">
                {{ number_format($totalOrders) }} <span class="text-xs font-normal text-stone-400">pesanan</span>
            </div>
            <div class="text-xs text-stone-500 flex items-center gap-2 pt-1">
                <span class="font-bold text-emerald-700">{{ $paidOrders }} lunas</span> &bull;
                <span class="font-bold text-amber-600">{{ $pendingOrders }} menunggu</span>
            </div>
        </div>

        {{-- Pengajuan Sekolah --}}
        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-xs space-y-2">
            <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Pengajuan Paket Sekolah</span>
            <div class="text-2xl sm:text-3xl font-black text-stone-900">
                {{ number_format($totalSchoolApps) }} <span class="text-xs font-normal text-stone-400">pengajuan</span>
            </div>
            <div class="text-xs text-stone-500 flex items-center gap-2 pt-1">
                <span class="font-bold text-amber-600">{{ $pendingSchoolApps }} perlu ditinjau</span> &bull;
                <span class="font-bold text-emerald-700">{{ $approvedSchoolApps }} disetujui</span>
            </div>
        </div>

        {{-- E-Ticket Terbit --}}
        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-xs space-y-2">
            <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">E-Ticket Diterbitkan</span>
            <div class="text-2xl sm:text-3xl font-black text-emerald-700">
                {{ number_format($totalETickets) }} <span class="text-xs font-normal text-stone-400">tiket</span>
            </div>
            <div class="text-xs text-stone-500 pt-1">
                <span class="font-bold text-emerald-700">{{ $activeETickets }} tiket siap dipakai</span>
            </div>
        </div>
    </div>

    {{-- Grid 2 Kolom: Pesanan Terbaru & Pengajuan Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- 5 Pesanan Tiket Terbaru --}}
        <div class="bg-white rounded-3xl border border-stone-200 shadow-xs p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                <h3 class="font-extrabold text-stone-900 text-sm uppercase tracking-wider flex items-center gap-2">
                    <span>🛒</span>
                    <span>Pesanan Tiket Masuk Terbaru</span>
                </h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-stone-100 text-xs">
                @forelse ($recentOrders as $ro)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-bold text-stone-900">
                                #ORD-{{ str_pad($ro->id, 5, '0', STR_PAD_LEFT) }} &bull; {{ $ro->user->name ?? '-' }}
                            </div>
                            <div class="text-[11px] text-stone-400 mt-0.5">
                                Kunjungan: {{ \Carbon\Carbon::parse($ro->visit_date)->format('d/m/Y') }} &bull; Rp {{ number_format($ro->total_price, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="text-right">
                            @if ($ro->status === 'paid')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Lunas</span>
                            @elseif ($ro->status === 'pending')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Pending</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-stone-100 text-stone-600">{{ $ro->status }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-stone-400">Belum ada transaksi pesanan tiket.</div>
                @endforelse
            </div>
        </div>

        {{-- 5 Pengajuan Sekolah Terbaru --}}
        <div class="bg-white rounded-3xl border border-stone-200 shadow-xs p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                <h3 class="font-extrabold text-stone-900 text-sm uppercase tracking-wider flex items-center gap-2">
                    <span>📋</span>
                    <span>Pengajuan Sekolah Terbaru</span>
                </h3>
                <a href="{{ route('admin.school-applications.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-stone-100 text-xs">
                @forelse ($recentSchoolApps as $rsa)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-bold text-stone-900">{{ $rsa->school_name }}</div>
                            <div class="text-[11px] text-stone-400 mt-0.5">
                                {{ $rsa->schoolPackage->name ?? '-' }} ({{ $rsa->participant_count }} siswa)
                            </div>
                        </div>
                        <div class="text-right">
                            @if ($rsa->status === 'pending')
                                <a href="{{ route('admin.school-applications.show', $rsa) }}"
                                   class="px-2.5 py-1 rounded-xl text-[10px] font-bold bg-amber-500 text-white hover:bg-amber-600 transition">
                                    Tinjau
                                </a>
                            @elseif ($rsa->status === 'approved')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                            @elseif ($rsa->status === 'paid')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200">Lunas</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-stone-400">Belum ada pengajuan kunjungan sekolah.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
