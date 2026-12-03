@extends('layouts.app')

@section('title', 'Riwayat Pengajuan Paket Sekolah - The Nice Park Rumpin')

@section('content')
<div class="park-shell py-10 space-y-6">
    {{-- Header --}}
    <div class="park-card p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0F1F17] tracking-tight">Pengajuan Paket Sekolah</h1>
            <p class="text-xs sm:text-sm text-[#3D4337]/85 mt-1">
                Pantau status persetujuan pengajuan kunjungan rombongan sekolah Anda oleh pihak pengelola.
            </p>
        </div>
        <div>
            <a href="{{ route('customer.school-applications.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition text-sm">
                <span>+</span>
                <span>Ajukan Paket Baru</span>
            </a>
        </div>
    </div>

    {{-- Daftar Pengajuan --}}
    @if ($applications->count() > 0)
        <div class="park-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#3D4337]">
                    <thead class="bg-[#F3F4EE] text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider border-b border-[#C7CBB8]">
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
                    <tbody class="divide-y divide-[#C7CBB8]/60">
                        @foreach ($applications as $app)
                            <tr class="hover:bg-[#F3F4EE]/60 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-extrabold text-[#0F1F17] text-sm">
                                        #SCH-{{ str_pad($app->id, 5, '0', STR_PAD_LEFT) }}
                                    </div>
                                    <div class="text-[11px] text-[#6B7F67]">
                                        {{ $app->created_at->format('d/m/Y') }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-bold text-[#0F1F17] text-sm">{{ $app->school_name }}</div>
                                    <div class="text-xs text-[#6B7F67]">PJ: {{ $app->responsible_person }}</div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#3D4337] text-xs">
                                        {{ $app->schoolPackage->name ?? 'Paket Sekolah' }}
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-[#0F1F17] text-xs sm:text-sm">
                                        {{ \Carbon\Carbon::parse($app->visit_date)->translatedFormat('d M Y') }}
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-[#0F1F17] font-semibold text-xs">
                                    {{ number_format($app->participant_count) }} siswa
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap font-extrabold text-[#1E3A2E]">
                                    Rp {{ number_format($app->payment->amount ?? $app->calculateTotal(), 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($app->status === 'pending')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            Menunggu Persetujuan
                                        </span>
                                    @elseif ($app->status === 'approved')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#C7CBB8]/45 text-[#1E3A2E] border border-[#6B7F67]/40">
                                            Disetujui (Bayar)
                                        </span>
                                    @elseif ($app->status === 'rejected')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200" title="{{ $app->rejection_reason }}">
                                            Ditolak
                                        </span>
                                    @elseif ($app->status === 'paid')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#1E3A2E] text-[#FAFAF6]">
                                            Lunas
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                    <a href="{{ route('customer.school-applications.show', $app) }}"
                                       class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold transition {{ $app->status === 'approved' ? 'bg-[#1E3A2E] text-[#FAFAF6] hover:bg-[#3E5A3F]' : 'bg-[#F3F4EE] text-[#3D4337] border border-[#C7CBB8] hover:bg-[#C7CBB8]/40' }}">
                                        {{ $app->status === 'approved' ? 'Bayar / Rincian' : 'Rincian' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($applications->hasPages())
                <div class="px-6 py-4 border-t border-[#C7CBB8] bg-[#F3F4EE]">
                    {{ $applications->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="park-card p-12 text-center max-w-md mx-auto space-y-4">
            <div>
                <h3 class="font-serif text-lg font-semibold text-[#0F1F17]">Belum Ada Pengajuan Sekolah</h3>
                <p class="text-xs text-[#6B7F67] mt-1.5">Anda belum pernah mengirimkan formulir permohonan kunjungan paket sekolah.</p>
            </div>
            <a href="{{ route('customer.school-applications.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition text-xs">
                Ajukan Paket Sekolah Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
