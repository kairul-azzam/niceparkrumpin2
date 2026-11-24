@extends('layouts.app')

@section('title', 'Riwayat Pengajuan Paket Sekolah - The Nice Park Rumpin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    {{-- Header --}}
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-stone-900 tracking-tight">Pengajuan Paket Sekolah</h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Pantau status persetujuan pengajuan kunjungan rombongan sekolah Anda oleh pihak pengelola.
            </p>
        </div>
        <div>
            <a href="{{ route('customer.school-applications.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm shadow-emerald-200 transition text-sm">
                <span>➕</span>
                <span>Ajukan Paket Baru</span>
            </a>
        </div>
    </div>

    {{-- Daftar Pengajuan --}}
    @if ($applications->count() > 0)
        <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-stone-600">
                    <thead class="bg-stone-50 text-[11px] font-bold text-stone-400 uppercase tracking-wider border-b border-stone-200">
                        <tr>
                            <th class="px-6 py-4">Nomor & Tanggal</th>
                            <th class="px-6 py-4">Nama Sekolah</th>
                            <th class="px-6 py-4">Paket Kunjungan</th>
                            <th class="px-6 py-4">Jadwal Kunjungan</th>
                            <th class="px-6 py-4">Jumlah Peserta</th>
                            <th class="px-6 py-4">Total Biaya</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach ($applications as $app)
                            <tr class="hover:bg-stone-50/70 transition">
                                {{-- Nomor Pengajuan --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-extrabold text-stone-900 text-sm">
                                        #SCH-{{ str_pad($app->id, 5, '0', STR_PAD_LEFT) }}
                                    </div>
                                    <div class="text-[11px] text-stone-400">
                                        {{ $app->created_at->format('d/m/Y') }}
                                    </div>
                                </td>

                                {{-- Nama Sekolah --}}
                                <td class="px-6 py-4">
                                    <div class="font-bold text-stone-900 text-sm">{{ $app->school_name }}</div>
                                    <div class="text-xs text-stone-500">PJ: {{ $app->responsible_person }}</div>
                                </td>

                                {{-- Paket --}}
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-stone-800 text-xs">
                                        {{ $app->schoolPackage->name ?? 'Paket Sekolah' }}
                                    </div>
                                </td>

                                {{-- Jadwal Kunjungan --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-stone-800 text-xs sm:text-sm">
                                        📅 {{ \Carbon\Carbon::parse($app->visit_date)->translatedFormat('d M Y') }}
                                    </div>
                                </td>

                                {{-- Jumlah Peserta --}}
                                <td class="px-6 py-4 whitespace-nowrap text-stone-800 font-semibold text-xs">
                                    {{ number_format($app->participant_count) }} siswa
                                </td>

                                {{-- Total Biaya --}}
                                <td class="px-6 py-4 whitespace-nowrap font-black text-emerald-700">
                                    Rp {{ number_format($app->payment->amount ?? $app->calculateTotal(), 0, ',', '.') }}
                                </td>

                                {{-- Status Badge --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($app->status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            Menunggu Persetujuan
                                        </span>
                                    @elseif ($app->status === 'approved')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Disetujui (Bayar)
                                        </span>
                                    @elseif ($app->status === 'rejected')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200" title="{{ $app->rejection_reason }}">
                                            Ditolak
                                        </span>
                                    @elseif ($app->status === 'paid')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-teal-50 text-teal-700 border border-teal-200">
                                            Lunas
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                    <a href="{{ route('customer.school-applications.show', $app) }}"
                                       class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $app->status === 'approved' ? 'bg-emerald-600 text-white hover:bg-emerald-700 shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' }}">
                                        {{ $app->status === 'approved' ? 'Bayar / Rincian' : 'Rincian' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($applications->hasPages())
                <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                    {{ $applications->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-3xl border border-stone-200 p-12 text-center max-w-md mx-auto space-y-4">
            <span class="text-6xl block">🏫</span>
            <div>
                <h3 class="text-base font-bold text-stone-900">Belum Ada Pengajuan Sekolah</h3>
                <p class="text-xs text-stone-500 mt-1">Anda belum pernah mengirimkan formulir permohonan kunjungan paket sekolah.</p>
            </div>
            <a href="{{ route('customer.school-applications.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition text-xs">
                Ajukan Paket Sekolah Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
