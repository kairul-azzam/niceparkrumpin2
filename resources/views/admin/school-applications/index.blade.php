@extends('layouts.admin')

@section('title', 'Pengajuan Paket Kunjungan Sekolah')

@section('content')
<div class="space-y-6">
    {{-- Header Section --}}
    <div class="bg-white p-6 rounded-2xl border border-[#C7CBB8] shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-[#0F1F17] tracking-tight">Pengajuan Kunjungan Sekolah</h1>
            <p class="text-xs text-[#6B7F67] mt-1">
                Tinjau permohonan kunjungan rombongan sekolah. Berikan persetujuan atau penolakan dengan alasan yang jelas.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#F3F4EE] text-[#3D4337] border border-[#C7CBB8]">
                Total: {{ $applications->total() }} Pengajuan
            </span>
        </div>
    </div>

    {{-- Filter Status Tabs & Search --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @php $baseQuery = array_filter(['search' => $search, 'per_page' => $perPage !== 10 ? $perPage : null]); @endphp
            <a href="{{ route('admin.school-applications.index', $baseQuery) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ !$status ? 'bg-stone-900 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                Semua Pengajuan
            </a>
            <a href="{{ route('admin.school-applications.index', array_merge($baseQuery, ['status' => 'pending'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'pending' ? 'bg-amber-600 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ⏳ Menunggu Tinjauan
            </a>
            <a href="{{ route('admin.school-applications.index', array_merge($baseQuery, ['status' => 'approved'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'approved' ? 'bg-[#1E3A2E] text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ✓ Disetujui (Approved)
            </a>
            <a href="{{ route('admin.school-applications.index', array_merge($baseQuery, ['status' => 'rejected'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'rejected' ? 'bg-rose-600 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                ✕ Ditolak (Rejected)
            </a>
            <a href="{{ route('admin.school-applications.index', array_merge($baseQuery, ['status' => 'paid'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $status === 'paid' ? 'bg-teal-700 text-white' : 'bg-white text-[#3D4337] hover:bg-[#F3F4EE] border border-[#C7CBB8]' }}">
                💳 Lunas (Paid)
            </a>
        </div>

        <div class="w-full lg:w-[28rem]">
            <x-admin-search-bar
                :action="route('admin.school-applications.index')"
                placeholder="Cari nama sekolah, penanggung jawab, atau paket..."
                :search="$search"
                :status="$status"
                :per-page="$perPage"
                :reset-url="route('admin.school-applications.index', array_filter(['status' => $status]))"
            />
        </div>
    </div>

    {{-- Tabel Pengajuan --}}
    <div class="bg-white rounded-2xl border border-[#C7CBB8] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#3D4337]">
                <thead class="bg-[#F3F4EE] text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider border-b border-[#C7CBB8]">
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
                <tbody class="divide-y divide-[#C7CBB8]/60">
                    @forelse ($applications as $app)
                        <tr class="hover:bg-[#F3F4EE]/70 transition">
                            {{-- Nomor & Tanggal Buat --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-extrabold text-[#0F1F17] text-sm">
                                    #SCH-{{ str_pad($app->id, 5, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="text-[11px] text-[#6B7F67]">
                                    {{ $app->created_at->format('d/m/Y') }}
                                </div>
                            </td>

                            {{-- Sekolah & Pemohon --}}
                            <td class="px-6 py-4">
                                <div class="font-bold text-[#0F1F17] text-sm">{{ $app->school_name }}</div>
                                <div class="text-xs text-[#6B7F67]">PJ: {{ $app->responsible_person }}</div>
                                <div class="text-[11px] text-[#6B7F67]">Akun: {{ $app->user->name ?? '-' }}</div>
                            </td>

                            {{-- Paket --}}
                            <td class="px-6 py-4">
                                <div class="font-semibold text-[#0F1F17] text-xs">
                                    {{ $app->schoolPackage->name ?? 'Paket Sekolah' }}
                                </div>
                            </td>

                            {{-- Jadwal Kunjungan --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-[#0F1F17] text-xs">
                                    📅 {{ \Carbon\Carbon::parse($app->visit_date)->translatedFormat('d M Y') }}
                                </div>
                            </td>

                            {{-- Peserta --}}
                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-[#0F1F17] text-xs">
                                {{ number_format($app->participant_count) }} siswa
                            </td>

                            {{-- Total Tagihan --}}
                            <td class="px-6 py-4 whitespace-nowrap font-black text-[#1E3A2E]">
                                Rp {{ number_format($app->payment->amount ?? $app->calculateTotal(), 0, ',', '.') }}
                            </td>

                            {{-- Status Badge --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($app->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Perlu Ditinjau
                                    </span>
                                @elseif ($app->status === 'approved')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#C7CBB8]/35 text-[#1E3A2E] border border-[#C7CBB8]">
                                        Disetujui
                                    </span>
                                @elseif ($app->status === 'rejected')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Ditolak
                                    </span>
                                @elseif ($app->status === 'paid')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#C7CBB8]/40 text-[#1E3A2E] border border-[#C7CBB8]">
                                        Lunas (Paid)
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a href="{{ route('admin.school-applications.show', $app) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-[#0F1F17] bg-[#F3F4EE] hover:bg-stone-200 transition">
                                    🔍 Tinjau Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-[#6B7F67] text-sm">
                                Tidak ada data pengajuan sekolah dengan filter status yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <x-admin-pagination :paginator="$applications" />
    </div>
</div>
@endsection
