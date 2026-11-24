@extends('layouts.admin')

@section('title', 'Pengajuan Paket Kunjungan Sekolah')

@section('content')
<div class="space-y-6">
    {{-- Header Section --}}
    <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-stone-900 tracking-tight">Pengajuan Kunjungan Sekolah</h1>
            <p class="text-xs text-stone-500 mt-1">
                Tinjau permohonan kunjungan rombongan sekolah. Berikan persetujuan atau penolakan dengan alasan yang jelas.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200">
                Total: {{ $applications->total() }} Pengajuan
            </span>
        </div>
    </div>

    {{-- Filter Status Tabs --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-2">
        <a href="{{ route('admin.school-applications.index') }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ !$status ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            Semua Pengajuan
        </a>
        <a href="{{ route('admin.school-applications.index', ['status' => 'pending']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'pending' ? 'bg-amber-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ⏳ Menunggu Tinjauan
        </a>
        <a href="{{ route('admin.school-applications.index', ['status' => 'approved']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'approved' ? 'bg-emerald-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ✓ Disetujui (Approved)
        </a>
        <a href="{{ route('admin.school-applications.index', ['status' => 'rejected']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'rejected' ? 'bg-rose-600 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            ✕ Ditolak (Rejected)
        </a>
        <a href="{{ route('admin.school-applications.index', ['status' => 'paid']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'paid' ? 'bg-teal-700 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
            💳 Lunas (Paid)
        </a>
    </div>

    {{-- Tabel Pengajuan --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-stone-600">
                <thead class="bg-stone-50 text-[11px] font-bold text-stone-400 uppercase tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="px-6 py-4">Nomor & Tanggal</th>
                        <th class="px-6 py-4">Sekolah & Pemohon</th>
                        <th class="px-6 py-4">Paket Kunjungan</th>
                        <th class="px-6 py-4">Jadwal Kunjungan</th>
                        <th class="px-6 py-4">Peserta</th>
                        <th class="px-6 py-4">Estimasi Tagihan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($applications as $app)
                        <tr class="hover:bg-stone-50/70 transition">
                            {{-- Nomor & Tanggal Buat --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-extrabold text-stone-900 text-sm">
                                    #SCH-{{ str_pad($app->id, 5, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="text-[11px] text-stone-400">
                                    {{ $app->created_at->format('d/m/Y') }}
                                </div>
                            </td>

                            {{-- Sekolah & Pemohon --}}
                            <td class="px-6 py-4">
                                <div class="font-bold text-stone-900 text-sm">{{ $app->school_name }}</div>
                                <div class="text-xs text-stone-500">PJ: {{ $app->responsible_person }}</div>
                                <div class="text-[11px] text-stone-400">Akun: {{ $app->user->name ?? '-' }}</div>
                            </td>

                            {{-- Paket --}}
                            <td class="px-6 py-4">
                                <div class="font-semibold text-stone-800 text-xs">
                                    {{ $app->schoolPackage->name ?? 'Paket Sekolah' }}
                                </div>
                            </td>

                            {{-- Jadwal Kunjungan --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-stone-800 text-xs">
                                    📅 {{ \Carbon\Carbon::parse($app->visit_date)->translatedFormat('d M Y') }}
                                </div>
                            </td>

                            {{-- Peserta --}}
                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-stone-800 text-xs">
                                {{ number_format($app->participant_count) }} siswa
                            </td>

                            {{-- Total Tagihan --}}
                            <td class="px-6 py-4 whitespace-nowrap font-black text-emerald-700">
                                Rp {{ number_format($app->payment->amount ?? $app->calculateTotal(), 0, ',', '.') }}
                            </td>

                            {{-- Status Badge --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($app->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Perlu Ditinjau
                                    </span>
                                @elseif ($app->status === 'approved')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Disetujui
                                    </span>
                                @elseif ($app->status === 'rejected')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Ditolak
                                    </span>
                                @elseif ($app->status === 'paid')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-teal-50 text-teal-700 border border-teal-200">
                                        Lunas (Paid)
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a href="{{ route('admin.school-applications.show', $app) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-stone-800 bg-stone-100 hover:bg-stone-200 transition">
                                    🔍 Tinjau Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-stone-400 text-sm">
                                Tidak ada data pengajuan sekolah dengan filter status yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($applications->hasPages())
            <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                {{ $applications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
