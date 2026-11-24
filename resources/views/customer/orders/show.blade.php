@extends('layouts.app')

@section('title', 'Rincian Pesanan #ORD-' . str_pad($order->id, 5, '0', STR_PAD_LEFT) . ' - The Nice Park Rumpin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-stone-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
        <span>/</span>
        <a href="{{ route('customer.orders.index') }}" class="hover:text-emerald-700">Pesanan Saya</a>
        <span>/</span>
        <span class="text-stone-900 font-semibold">Pesanan #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
    </nav>

    {{-- Banner Notifikasi Berhasil Jika Sudah Paid --}}
    @if ($order->status === 'paid')
        <div class="mb-6 p-5 bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 rounded-3xl flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-lg font-bold shrink-0 shadow-xs">
                    ✓
                </div>
                <div>
                    <h3 class="font-black text-sm text-emerald-950">Pembayaran Berhasil Terverifikasi!</h3>
                    <p class="text-xs text-emerald-800 mt-0.5">
                        Transaksi telah dikonfirmasi oleh sistem. E-Ticket resmi Anda telah diterbitkan dan siap digunakan saat berkunjung.
                    </p>
                </div>
            </div>
            @if ($order->eTicket)
                <div class="flex items-center gap-2">
                    <a href="{{ route('customer.e-tickets.show', $order->eTicket) }}"
                       class="px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-xs transition inline-flex items-center gap-1.5">
                        <span>🎫</span>
                        <span>Lihat E-Ticket</span>
                    </a>
                    <a href="{{ route('customer.e-tickets.print', $order->eTicket) }}"
                       target="_blank"
                       class="px-3.5 py-2.5 rounded-xl text-xs font-bold text-stone-700 bg-white hover:bg-stone-100 border border-stone-200 shadow-2xs transition inline-flex items-center gap-1.5">
                        <span>🖨️</span>
                        <span>Cetak PDF</span>
                    </a>
                </div>
            @endif
        </div>
    @endif

    {{-- Invoice Card --}}
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden space-y-6">
        {{-- Header Invoice --}}
        <div class="p-6 sm:p-8 bg-stone-900 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs uppercase tracking-wider text-emerald-400 font-bold block mb-1">
                    Faktur Pemesanan Tiket
                </span>
                <h1 class="text-2xl font-black tracking-tight text-white">
                    #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                </h1>
                <p class="text-xs text-stone-400 mt-1">
                    Dipesan pada: {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>

            {{-- Status Badge --}}
            <div>
                @if ($order->status === 'pending')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        Menunggu Pembayaran
                    </span>
                @elseif ($order->status === 'paid')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                        <span>✓</span>
                        Lunas (Paid)
                    </span>
                @elseif ($order->status === 'cancelled')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-500/40">
                        <span>✕</span>
                        Dibatalkan
                    </span>
                @elseif ($order->status === 'expired')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-stone-500/20 text-stone-300 border border-stone-500/40">
                        <span>⏳</span>
                        Kedaluwarsa
                    </span>
                @endif
            </div>
        </div>

        {{-- Info Pengunjung & Tanggal Kunjungan --}}
        <div class="px-6 sm:px-8 grid grid-cols-1 sm:grid-cols-2 gap-6 pb-6 border-b border-stone-100 text-sm">
            <div>
                <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block mb-1">Pemesan</span>
                <div class="font-bold text-stone-900">{{ $order->user->name }}</div>
                <div class="text-xs text-stone-500">{{ $order->user->email }}</div>
            </div>

            <div>
                <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block mb-1">Jadwal Kunjungan</span>
                <div class="font-extrabold text-emerald-700 text-base">
                    📅 {{ \Carbon\Carbon::parse($order->visit_date)->translatedFormat('l, d F Y') }}
                </div>
                <div class="text-xs text-stone-400">Pintu masuk buka: 08.00 - 17.00 WIB</div>
            </div>
        </div>

        {{-- Tabel Detail Tiket --}}
        <div class="px-6 sm:px-8 space-y-4">
            <h3 class="font-bold text-sm text-stone-900 uppercase tracking-wider">Rincian Tiket yang Dipesan</h3>

            <div class="border border-stone-200 rounded-2xl overflow-hidden">
                <table class="w-full text-left text-sm text-stone-600">
                    <thead class="bg-stone-50 text-[11px] font-bold text-stone-400 uppercase tracking-wider border-b border-stone-200">
                        <tr>
                            <th class="px-5 py-3">Jenis Tiket</th>
                            <th class="px-5 py-3 text-right">Harga Satuan</th>
                            <th class="px-5 py-3 text-center">Jumlah</th>
                            <th class="px-5 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach ($order->orderDetails as $detail)
                            <tr>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-stone-900">{{ $detail->ticket->name ?? 'Tiket' }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    Rp {{ number_format($detail->price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-center font-bold text-stone-800 whitespace-nowrap">
                                    {{ $detail->quantity }} lembar
                                </td>
                                <td class="px-5 py-3.5 text-right font-extrabold text-stone-900 whitespace-nowrap">
                                    Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-stone-50 font-bold text-stone-900">
                        <tr>
                            <td colspan="3" class="px-5 py-3.5 text-right uppercase text-xs">Total Pembayaran:</td>
                            <td class="px-5 py-3.5 text-right text-lg font-black text-emerald-700 whitespace-nowrap">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Bagian Aksi Pembayaran / Status --}}
        <div class="p-6 sm:p-8 bg-stone-50 border-t border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <a href="{{ route('customer.orders.index') }}" class="text-xs font-semibold text-stone-600 hover:text-stone-900">
                &larr; Lihat Semua Riwayat Pesanan
            </a>

            <div>
                @if ($order->status === 'pending')
                    <div class="flex flex-wrap items-center gap-3">
                        {{-- Tombol Cek Status Manual jika sudah pernah ada sesi bayar --}}
                        @if ($order->payment && $order->payment->transaction_id)
                            <button type="button"
                                    id="btn-sync-status"
                                    class="inline-flex items-center gap-2 px-4 py-3 rounded-xl font-bold text-stone-700 bg-white hover:bg-stone-100 border border-stone-200 shadow-2xs transition text-sm">
                                <span>🔄</span>
                                <span>Cek Status Pembayaran</span>
                            </button>
                        @endif

                        {{-- Tombol Bayar Midtrans --}}
                        <button type="button"
                                id="btn-pay"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 shadow-md shadow-emerald-200 transition text-sm">
                            <span>💳</span>
                            <span>Bayar Sekarang (Rp {{ number_format($order->total_price, 0, ',', '.') }})</span>
                        </button>
                    </div>
                @elseif ($order->status === 'paid')
                    @if ($order->eTicket)
                        <a href="{{ route('customer.e-tickets.show', $order->eTicket) }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-md shadow-emerald-200 transition text-sm">
                            <span>🎫</span>
                            <span>Buka E-Ticket Resmi</span>
                        </a>
                    @else
                        <span class="text-xs text-emerald-700 font-semibold">
                            ✓ Pembayaran Terkonfirmasi. E-Ticket sedang diproses.
                        </span>
                    @endif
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
        const btnPay = document.getElementById('btn-pay');
        if (!btnPay) return;

        btnPay.addEventListener('click', async function () {
            btnPay.disabled = true;
            const originalText = btnPay.innerHTML;
            btnPay.innerHTML = '<span>⏳</span><span>Menghubungi Midtrans...</span>';

            try {
                const response = await fetch("{{ route('customer.orders.snap-token', $order) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Gagal membuat sesi pembayaran Midtrans.');
                }

                // Buka pop-up Midtrans Snap
                window.snap.pay(data.snap_token, {
                    onSuccess: async function (result) {
                        btnPay.innerHTML = '<span>⏳</span><span>Memverifikasi status ke server...</span>';
                        try {
                            await fetch("{{ route('customer.orders.sync-payment', $order) }}", {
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
                            await fetch("{{ route('customer.orders.sync-payment', $order) }}", {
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

        // Handler untuk tombol cek status manual
        const btnSync = document.getElementById('btn-sync-status');
        if (btnSync) {
            btnSync.addEventListener('click', async function () {
                btnSync.disabled = true;
                const orig = btnSync.innerHTML;
                btnSync.innerHTML = '<span>⏳</span><span>Memeriksa ke Midtrans...</span>';

                try {
                    const res = await fetch("{{ route('customer.orders.sync-payment', $order) }}", {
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
                    btnSync.disabled = false;
                    btnSync.innerHTML = orig;
                }
            });
        }
    });
</script>
@endpush
@endsection
