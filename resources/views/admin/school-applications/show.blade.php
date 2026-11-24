@extends('layouts.admin')

@section('title', 'Tinjau Pengajuan #' . str_pad($schoolApplication->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.school-applications.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline flex items-center gap-1 mb-1">
                &larr; Kembali ke Daftar Pengajuan Sekolah
            </a>
            <h1 class="text-xl font-black text-stone-900 tracking-tight">
                Tinjauan Pengajuan #SCH-{{ str_pad($schoolApplication->id, 5, '0', STR_PAD_LEFT) }}
            </h1>
        </div>

        {{-- Status Badge --}}
        <div>
            @if ($schoolApplication->status === 'pending')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                    ⏳ Menunggu Keputusan Admin
                </span>
            @elseif ($schoolApplication->status === 'approved')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                    ✓ Disetujui
                </span>
            @elseif ($schoolApplication->status === 'rejected')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                    ✕ Ditolak
                </span>
            @elseif ($schoolApplication->status === 'paid')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-teal-100 text-teal-800 border border-teal-200">
                    💳 Pembayaran Lunas
                </span>
            @endif
        </div>
    </div>

    {{-- Detail Card --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden space-y-6 p-6 sm:p-8">
        {{-- Info Sekolah & Jadwal --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pb-6 border-b border-stone-100">
            <div class="space-y-3">
                <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Identitas Sekolah Pemohon</span>
                <div>
                    <div class="text-xs text-stone-400">Nama Lembaga / Sekolah:</div>
                    <div class="font-bold text-stone-900 text-base">{{ $schoolApplication->school_name }}</div>
                </div>
                <div>
                    <div class="text-xs text-stone-400">Guru / Penanggung Jawab:</div>
                    <div class="font-semibold text-stone-800">{{ $schoolApplication->responsible_person }}</div>
                </div>
                <div>
                    <div class="text-xs text-stone-400">Akun Pengguna Pemohon:</div>
                    <div class="text-xs text-stone-700 font-medium">
                        {{ $schoolApplication->user->name ?? '-' }} ({{ $schoolApplication->user->email ?? '-' }})
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Rencana Kunjungan Rombongan</span>
                <div>
                    <div class="text-xs text-stone-400">Jadwal Tanggal Kunjungan:</div>
                    <div class="font-extrabold text-emerald-800 text-base">
                        📅 {{ \Carbon\Carbon::parse($schoolApplication->visit_date)->translatedFormat('l, d F Y') }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-stone-400">Paket yang Diajukan:</div>
                    <div class="font-semibold text-stone-900">{{ $schoolApplication->schoolPackage->name }}</div>
                </div>
                <div>
                    <div class="text-xs text-stone-400">Jumlah Siswa / Peserta:</div>
                    <div class="font-bold text-stone-900">
                        {{ number_format($schoolApplication->participant_count) }} orang siswa
                        <span class="text-xs font-normal text-stone-500">(Syarat paket min. {{ $schoolApplication->schoolPackage->minimum_participants }})</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan Biaya --}}
        <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-2">
            <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Kalkulasi Tagihan (Sistem)</span>
            <div class="flex items-center justify-between text-xs sm:text-sm text-stone-600">
                <span>Tarif per Peserta:</span>
                <span class="font-semibold text-stone-800">Rp {{ number_format($schoolApplication->schoolPackage->price_per_person, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between text-xs sm:text-sm text-stone-600">
                <span>Jumlah Peserta:</span>
                <span class="font-semibold text-stone-800">{{ $schoolApplication->participant_count }} orang</span>
            </div>
            <div class="pt-2 border-t border-stone-200 flex items-center justify-between">
                <span class="text-xs font-bold text-stone-900 uppercase">Total Tagihan:</span>
                <span class="text-xl font-black text-emerald-700">
                    Rp {{ number_format($schoolApplication->payment->amount ?? $schoolApplication->calculateTotal(), 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Kondisi Status Rejection (Jika status rejected) --}}
        @if ($schoolApplication->status === 'rejected')
            <div class="p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-950 space-y-1 text-xs">
                <div class="font-bold text-rose-900">Alasan Penolakan yang Diberikan:</div>
                <p class="text-rose-800 leading-relaxed whitespace-pre-line">{{ $schoolApplication->rejection_reason }}</p>
            </div>
        @endif

        {{-- Panel Aksi Keputusan Admin (Hanya jika status pending) --}}
        @if ($schoolApplication->status === 'pending')
            <div class="pt-4 border-t border-stone-200 space-y-6">
                <div>
                    <h3 class="text-sm font-extrabold text-stone-900">Keputusan Administrator</h3>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Tentukan apakah kunjungan rombongan sekolah ini dapat diterima atau perlu ditolak dengan memberikan alasan.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- 1. Opsi Setujui (Approve) --}}
                    <div class="p-5 rounded-2xl bg-emerald-50/60 border border-emerald-200 space-y-3 flex flex-col justify-between">
                        <div class="space-y-1">
                            <span class="font-bold text-sm text-emerald-950 block">✓ Setujui Pengajuan</span>
                            <p class="text-xs text-emerald-800 leading-relaxed">
                                Jadwal dan kuota tersedia. Pelanggan akan mendapatkan izin untuk melanjutkan ke pembayaran via Midtrans.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('admin.school-applications.approve', $schoolApplication) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin MENYETUJUI pengajuan kunjungan dari sekolah ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 shadow-sm transition">
                                Setujui Pengajuan Ini &rarr;
                            </button>
                        </form>
                    </div>

                    {{-- 2. Opsi Tolak (Reject dengan Alasan Wajib) --}}
                    <div class="p-5 rounded-2xl bg-rose-50/60 border border-rose-200 space-y-3">
                        <div class="space-y-1">
                            <span class="font-bold text-sm text-rose-950 block">✕ Tolak Pengajuan</span>
                            <p class="text-xs text-rose-800 leading-relaxed">
                                Berikan alasan penolakan yang jelas (kuota penuh, jadwal bentrok, dll). Alasan wajib diisi.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('admin.school-applications.reject', $schoolApplication) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin MENOLAK pengajuan kunjungan sekolah ini?')">
                            @csrf
                            @method('PATCH')

                            <div class="space-y-2">
                                <textarea name="rejection_reason"
                                          rows="3"
                                          required
                                          placeholder="Tuliskan alasan penolakan secara jelas di sini..."
                                          class="w-full p-2.5 rounded-xl border border-rose-300 text-xs focus:ring-2 focus:ring-rose-500 focus:border-rose-500 bg-white">{{ old('rejection_reason') }}</textarea>
                                @error('rejection_reason')
                                    <p class="text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                                @enderror

                                <button type="submit"
                                        class="w-full py-2 px-4 rounded-xl text-xs font-bold text-rose-700 bg-rose-100 hover:bg-rose-200 border border-rose-300 transition">
                                    Kirim Penolakan dengan Alasan Ini
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="pt-4 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
                <span>Status pengajuan ini sudah final ({{ $schoolApplication->status }}).</span>
                <a href="{{ route('admin.school-applications.index') }}" class="font-semibold text-emerald-700 hover:underline">
                    &larr; Kembali ke Daftar Pengajuan
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
