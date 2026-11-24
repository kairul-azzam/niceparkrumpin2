@extends('layouts.app')

@section('title', 'Status Pengajuan Sekolah #SCH-' . str_pad($schoolApplication->id, 5, '0', STR_PAD_LEFT) . ' - The Nice Park Rumpin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-stone-500 mb-2">
        <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
        <span>/</span>
        <a href="{{ route('customer.school-applications.index') }}" class="hover:text-emerald-700">Pengajuan Saya</a>
        <span>/</span>
        <span class="text-stone-900 font-semibold">#SCH-{{ str_pad($schoolApplication->id, 5, '0', STR_PAD_LEFT) }}</span>
    </nav>

    {{-- Banner Berhasil Jika Sudah Paid --}}
    @if ($schoolApplication->status === 'paid')
        <div class="mb-6 p-5 bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 rounded-3xl flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-lg font-bold shrink-0 shadow-xs">
                    ✓
                </div>
                <div>
                    <h3 class="font-black text-sm text-emerald-950">Pembayaran Rombongan Berhasil Terverifikasi!</h3>
                    <p class="text-xs text-emerald-800 mt-0.5">
                        Transaksi telah dikonfirmasi oleh sistem. E-Ticket rombongan sekolah Anda telah terbit dan siap digunakan.
                    </p>
                </div>
            </div>
            @if ($schoolApplication->eTicket)
                <div class="flex items-center gap-2">
                    <a href="{{ route('customer.e-tickets.show', $schoolApplication->eTicket) }}"
                       class="px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-xs transition inline-flex items-center gap-1.5">
                        <span>🎫</span>
                        <span>Lihat E-Ticket</span>
                    </a>
                    <a href="{{ route('customer.e-tickets.print', $schoolApplication->eTicket) }}"
                       target="_blank"
                       class="px-3.5 py-2.5 rounded-xl text-xs font-bold text-stone-700 bg-white hover:bg-stone-100 border border-stone-200 shadow-2xs transition inline-flex items-center gap-1.5">
                        <span>🖨️</span>
                        <span>Cetak PDF</span>
                    </a>
                </div>
            @endif
        </div>
    @endif

    {{-- Kartu Status Pengajuan --}}
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden space-y-6">
        {{-- Header Status --}}
        <div class="p-6 sm:p-8 bg-stone-900 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs uppercase tracking-wider text-teal-400 font-bold block mb-1">
                    Pengajuan Kunjungan Sekolah
                </span>
                <h1 class="text-2xl font-black tracking-tight text-white">
                    #SCH-{{ str_pad($schoolApplication->id, 5, '0', STR_PAD_LEFT) }}
                </h1>
                <p class="text-xs text-stone-400 mt-1">
                    Diajukan pada: {{ $schoolApplication->created_at->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>

            {{-- Badge Status Utama --}}
            <div>
                @if ($schoolApplication->status === 'pending')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        Menunggu Persetujuan Admin
                    </span>
                @elseif ($schoolApplication->status === 'approved')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                        <span>✓</span>
                        Disetujui (Siap Dibayar)
                    </span>
                @elseif ($schoolApplication->status === 'rejected')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-500/40">
                        <span>✕</span>
                        Pengajuan Ditolak
                    </span>
                @elseif ($schoolApplication->status === 'paid')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-teal-500/20 text-teal-300 border border-teal-500/40">
                        <span>✓</span>
                        Lunas (Paid)
                    </span>
                @endif
            </div>
        </div>

        {{-- Banner Pesan Status --}}
        <div class="px-6 sm:px-8">
            @if ($schoolApplication->status === 'pending')
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-start gap-3">
                    <span class="text-lg">⏳</span>
                    <div>
                        <strong class="font-bold">Pengajuan Sedang Ditinjau Admin:</strong><br>
                        Pengelola taman sedang memeriksa kesiapan kuota dan fasilitas pada tanggal kunjungan yang diminta. Pembayaran baru dapat dilakukan setelah admin menyetujui pengajuan ini.
                    </div>
                </div>
            @elseif ($schoolApplication->status === 'approved')
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 text-xs flex items-start gap-3">
                    <span class="text-lg">🎉</span>
                    <div>
                        <strong class="font-bold">Pengajuan Anda Telah Disetujui!</strong><br>
                        Administrator telah menyetujui jadwal kunjungan sekolah Anda. Silakan lanjutkan ke pembayaran tagihan agar e-ticket resmi diterbitkan.
                    </div>
                </div>
            @elseif ($schoolApplication->status === 'rejected')
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-950 text-xs space-y-2">
                    <div class="flex items-center gap-2 font-bold text-rose-900">
                        <span>⚠️</span>
                        <span>Pengajuan Ditolak oleh Administrator</span>
                    </div>
                    <div class="p-3 bg-white/80 rounded-xl border border-rose-200 text-xs leading-relaxed text-rose-900">
                        <span class="font-semibold block mb-0.5 text-rose-950">Alasan Penolakan:</span>
                        {{ $schoolApplication->rejection_reason }}
                    </div>
                    <p class="text-[11px] text-rose-700">
                        Anda dapat mengajukan paket kembali dengan memilih tanggal atau paket alternatif.
                    </p>
                </div>
            @elseif ($schoolApplication->status === 'paid')
                <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200 text-teal-950 text-xs flex items-start gap-3">
                    <span class="text-lg">✅</span>
                    <div>
                        <strong class="font-bold">Pembayaran Telah Diverifikasi!</strong><br>
                        Tagihan paket kunjungan sekolah telah lunas dan e-ticket resmi rombongan Anda sudah aktif.
                    </div>
                </div>
            @endif
        </div>

        {{-- Data Rombongan Sekolah & Jadwal --}}
        <div class="px-6 sm:px-8 grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-3">
                <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Data Sekolah Pemohon</span>
                <div>
                    <div class="text-xs text-stone-500">Nama Sekolah:</div>
                    <div class="font-extrabold text-stone-900 text-base">{{ $schoolApplication->school_name }}</div>
                </div>
                <div>
                    <div class="text-xs text-stone-500">Guru / Penanggung Jawab:</div>
                    <div class="font-semibold text-stone-800">{{ $schoolApplication->responsible_person }}</div>
                </div>
                <div>
                    <div class="text-xs text-stone-500">Akun Pemohon:</div>
                    <div class="text-xs text-stone-700">{{ $schoolApplication->user->name }} ({{ $schoolApplication->user->email }})</div>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-3">
                <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Rencana Kunjungan</span>
                <div>
                    <div class="text-xs text-stone-500">Jadwal Tanggal:</div>
                    <div class="font-extrabold text-emerald-800 text-base">
                        📅 {{ \Carbon\Carbon::parse($schoolApplication->visit_date)->translatedFormat('l, d F Y') }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-stone-500">Paket yang Dipilih:</div>
                    <div class="font-semibold text-stone-900">{{ $schoolApplication->schoolPackage->name }}</div>
                </div>
                <div>
                    <div class="text-xs text-stone-500">Jumlah Siswa / Peserta:</div>
                    <div class="font-bold text-stone-900">{{ number_format($schoolApplication->participant_count) }} orang peserta</div>
                </div>
            </div>
        </div>

        {{-- Rincian Perhitungan Biaya --}}
        <div class="px-6 sm:px-8">
            <div class="p-5 rounded-2xl border border-stone-200 bg-white space-y-3">
                <span class="text-xs font-bold text-stone-400 uppercase tracking-wider block">Rincian Perhitungan Tagihan</span>

                <div class="flex items-center justify-between text-xs sm:text-sm">
                    <span class="text-stone-600">Tarif per Peserta:</span>
                    <span class="font-semibold text-stone-800">
                        Rp {{ number_format($schoolApplication->schoolPackage->price_per_person, 0, ',', '.') }} /siswa
                    </span>
                </div>

                <div class="flex items-center justify-between text-xs sm:text-sm">
                    <span class="text-stone-600">Total Peserta:</span>
                    <span class="font-semibold text-stone-800">{{ $schoolApplication->participant_count }} orang</span>
                </div>

                <div class="pt-3 border-t border-stone-100 flex items-center justify-between">
                    <span class="text-xs font-bold text-stone-900 uppercase">Total Tagihan (Server Calculated):</span>
                    <span class="text-xl font-black text-emerald-700">
                        Rp {{ number_format($schoolApplication->payment->amount ?? $schoolApplication->calculateTotal(), 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Aksi Pembayaran --}}
        <div class="p-6 sm:p-8 bg-stone-50 border-t border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <a href="{{ route('customer.school-applications.index') }}" class="text-xs font-semibold text-stone-600 hover:text-stone-900">
                &larr; Kembali ke Daftar Pengajuan
            </a>

            <div>
                @if ($schoolApplication->status === 'approved')
                    <div class="flex flex-wrap items-center gap-3">
                        @if ($schoolApplication->payment && $schoolApplication->payment->transaction_id)
                            <button type="button"
                                    id="btn-sync-school-status"
                                    class="inline-flex items-center gap-2 px-4 py-3 rounded-xl font-bold text-stone-700 bg-white hover:bg-stone-100 border border-stone-200 shadow-2xs transition text-sm">
                                <span>🔄</span>
                                <span>Cek Status Pembayaran</span>
                            </button>
                        @endif

                        {{-- Tombol Bayar (Hanya aktif jika status approved) --}}
                        <button type="button"
                                id="btn-pay-school"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 shadow-md shadow-emerald-200 transition text-sm">
                            <span>💳</span>
                            <span>Bayar Sekarang (Rp {{ number_format($schoolApplication->payment->amount ?? $schoolApplication->calculateTotal(), 0, ',', '.') }})</span>
                        </button>
                    </div>
                @elseif ($schoolApplication->status === 'paid' && $schoolApplication->eTicket)
                    <a href="{{ route('customer.e-tickets.show', $schoolApplication->eTicket) }}"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-md shadow-emerald-200 transition text-sm">
                        <span>🎫</span>
                        <span>Buka E-Ticket Rombongan</span>
                    </a>
                @elseif ($schoolApplication->status === 'pending')
                    <span class="text-xs text-amber-700 font-semibold bg-amber-50 px-3.5 py-2 rounded-xl border border-amber-200 inline-block">
                        🔒 Pembayaran ditutup hingga pengajuan disetujui admin
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
{{-- Midtrans Snap.js Sandbox --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnPay = document.getElementById('btn-pay-school');
        if (!btnPay) return;

        btnPay.addEventListener('click', async function () {
            btnPay.disabled = true;
            const originalText = btnPay.innerHTML;
            btnPay.innerHTML = '<span>⏳</span><span>Menghubungi Midtrans...</span>';

            try {
                const response = await fetch("{{ route('customer.school-applications.snap-token', $schoolApplication) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Gagal memproses pembayaran paket sekolah.');
                }

                window.snap.pay(data.snap_token, {
                    onSuccess: async function (result) {
                        btnPay.innerHTML = '<span>⏳</span><span>Memverifikasi status ke server...</span>';
                        try {
                            await fetch("{{ route('customer.school-applications.sync-payment', $schoolApplication) }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ order_id: result.order_id })
                            });
                        } catch (e) {
                            console.error('Sync payment error:', e);
                        }
                        window.location.reload();
                    },
                    onPending: async function (result) {
                        btnPay.innerHTML = '<span>⏳</span><span>Menyinkronkan status...</span>';
                        try {
                            await fetch("{{ route('customer.school-applications.sync-payment', $schoolApplication) }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ order_id: result.order_id })
                            });
                        } catch (e) {
                            console.error('Sync payment error:', e);
                        }
                        window.location.reload();
                    },
                    onError: function (result) {
                        alert('Pembayaran gagal atau dibatalkan.');
                        window.location.reload();
                    },
                    onClose: function () {
                        btnPay.disabled = false;
                        btnPay.innerHTML = originalText;
                        window.location.reload();
                    }
                });
            } catch (err) {
                alert(err.message || 'Terjadi kesalahan sistem.');
                btnPay.disabled = false;
                btnPay.innerHTML = originalText;
            }
        });

        // Handler untuk tombol cek status manual pengajuan sekolah
        const btnSyncSchool = document.getElementById('btn-sync-school-status');
        if (btnSyncSchool) {
            btnSyncSchool.addEventListener('click', async function () {
                btnSyncSchool.disabled = true;
                const orig = btnSyncSchool.innerHTML;
                btnSyncSchool.innerHTML = '<span>⏳</span><span>Memeriksa ke Midtrans...</span>';

                try {
                    const res = await fetch("{{ route('customer.school-applications.sync-payment', $schoolApplication) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    });

                    const resData = await res.json();
                    if (resData.status === 'paid') {
                        window.location.reload();
                    } else {
                        alert(resData.message || ('Status saat ini: ' + resData.status));
                        window.location.reload();
                    }
                } catch (e) {
                    alert('Gagal memeriksa status: ' + (e.message || 'Koneksi error'));
                    btnSyncSchool.disabled = false;
                    btnSyncSchool.innerHTML = orig;
                }
            });
        }
    });
</script>
@endpush
@endsection
