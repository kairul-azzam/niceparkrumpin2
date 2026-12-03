@extends('layouts.app')

@section('title', 'Rincian Pesanan #ORD-' . str_pad($order->id, 5, '0', STR_PAD_LEFT) . ' - The Nice Park Rumpin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-[#6B7F67] mb-6">
        <a href="{{ route('home') }}" class="hover:text-[#1E3A2E] transition">Beranda</a>
        <span>/</span>
        <a href="{{ route('customer.orders.index') }}" class="hover:text-[#1E3A2E] transition">Pesanan Saya</a>
        <span>/</span>
        <span class="text-[#0F1F17] font-semibold">Pesanan #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
    </nav>

    {{-- Banner Notifikasi Berhasil Jika Sudah Paid --}}
    @if ($order->status === 'paid')
        <div class="mb-6 p-5 bg-[#C7CBB8]/35 border border-[#6B7F67]/45 rounded-3xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-full bg-[#1E3A2E] text-[#C7CBB8] flex items-center justify-center text-base font-bold shrink-0">
                    ✓
                </div>
                <div>
                    <h3 class="font-bold text-sm text-[#0F1F17]">Pembayaran Berhasil Terverifikasi</h3>
                    <p class="text-xs text-[#3D4337] mt-0.5">
                        Transaksi telah dikonfirmasi oleh sistem. E-Ticket resmi Anda telah diterbitkan dan siap digunakan saat berkunjung.
                    </p>
                </div>
            </div>
            @if ($order->eTicket)
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('customer.e-tickets.show', $order->eTicket) }}"
                       class="px-4 py-2.5 rounded-full text-xs font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition inline-flex items-center gap-1.5">
                        <span>Lihat E-Ticket</span>
                    </a>
                    <a href="{{ route('customer.e-tickets.print', $order->eTicket) }}"
                       target="_blank"
                       class="px-4 py-2.5 rounded-full text-xs font-bold text-[#0F1F17] bg-[#FAFAF6] hover:bg-[#F3F4EE] border border-[#C7CBB8] transition inline-flex items-center gap-1.5">
                        <span>Cetak PDF</span>
                    </a>
                </div>
            @endif
        </div>
    @endif

    {{-- Invoice Card --}}
    <div class="park-card overflow-hidden space-y-6">
        {{-- Header Invoice --}}
        <div class="p-6 sm:p-8 bg-[#0F1F17] text-[#FAFAF6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs uppercase tracking-wider text-[#C7CBB8] font-bold block mb-1">
                    Faktur Pemesanan Tiket
                </span>
                <h1 class="font-serif text-2xl font-semibold tracking-tight text-[#FAFAF6]">
                    #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                </h1>
                <p class="text-xs text-[#C7CBB8]/75 mt-1">
                    Dipesan pada: {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>

            {{-- Status Badge --}}
            <div>
                @if ($order->status === 'pending')
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold bg-[#1E3A2E] text-[#C7CBB8] border border-[#6B7F67]/40">
                        <span class="w-2 h-2 rounded-full bg-[#C7CBB8] animate-pulse"></span>
                        Menunggu Pembayaran
                    </span>
                @elseif ($order->status === 'paid')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold bg-[#3E5A3F] text-[#FAFAF6] border border-[#6B7F67]/40">
                        <span>✓</span>
                        Lunas (Paid)
                    </span>
                @elseif ($order->status === 'cancelled')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-500/40">
                        <span>✕</span>
                        Dibatalkan
                    </span>
                @elseif ($order->status === 'expired')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold bg-[#3D4337]/50 text-[#C7CBB8] border border-[#6B7F67]/40">
                        Kedaluwarsa
                    </span>
                @endif
            </div>
        </div>

        {{-- Info Pengunjung & Tanggal Kunjungan --}}
        <div class="px-6 sm:px-8 grid grid-cols-1 sm:grid-cols-2 gap-6 pb-6 border-b border-[#C7CBB8]/60 text-sm">
            <div>
                <span class="text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider block mb-1">Pemesan</span>
                <div class="font-bold text-[#0F1F17]">{{ $order->user->name }}</div>
                <div class="text-xs text-[#3D4337]">{{ $order->user->email }}</div>
            </div>

            <div>
                <span class="text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider block mb-1">Jadwal Kunjungan</span>
                <div class="font-extrabold text-[#1E3A2E] text-base">
                    {{ \Carbon\Carbon::parse($order->visit_date)->translatedFormat('l, d F Y') }}
                </div>
                <div class="text-xs text-[#6B7F67]">Pintu masuk buka: 08.00 - 17.00 WIB</div>
            </div>
        </div>

        {{-- Tabel Detail Tiket --}}
        <div class="px-6 sm:px-8 space-y-4">
            <h3 class="font-bold text-xs text-[#6B7F67] uppercase tracking-wider">Rincian Tiket yang Dipesan</h3>

            <div class="border border-[#C7CBB8] rounded-2xl overflow-hidden">
                <table class="w-full text-left text-sm text-[#3D4337]">
                    <thead class="bg-[#F3F4EE] text-[11px] font-bold text-[#6B7F67] uppercase tracking-wider border-b border-[#C7CBB8]">
                        <tr>
                            <th class="px-5 py-3">Jenis Tiket</th>
                            <th class="px-5 py-3 text-right">Harga Satuan</th>
                            <th class="px-5 py-3 text-center">Jumlah</th>
                            <th class="px-5 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#C7CBB8]/60">
                        @foreach ($order->orderDetails as $detail)
                            <tr>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-[#0F1F17]">{{ $detail->ticket->name ?? 'Tiket' }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    Rp {{ number_format($detail->price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-center font-bold text-[#0F1F17] whitespace-nowrap">
                                    {{ $detail->quantity }} lembar
                                </td>
                                <td class="px-5 py-3.5 text-right font-extrabold text-[#0F1F17] whitespace-nowrap">
                                    Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-[#F3F4EE] font-bold text-[#0F1F17] border-t border-[#C7CBB8]">
                        <tr>
                            <td colspan="3" class="px-5 py-3.5 text-right uppercase text-xs text-[#3D4337]">Total Pembayaran:</td>
                            <td class="px-5 py-3.5 text-right text-lg font-extrabold text-[#1E3A2E] whitespace-nowrap">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Bagian Aksi Pembayaran / Status --}}
        <div class="p-6 sm:p-8 bg-[#F3F4EE] border-t border-[#C7CBB8] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <a href="{{ route('customer.orders.index') }}" class="text-xs font-semibold text-[#3D4337] hover:text-[#0F1F17]">
                &larr; Lihat Semua Riwayat Pesanan
            </a>

            <div>
                @if ($order->status === 'pending')
                    <div class="flex flex-wrap items-center gap-3">
                        @if ($order->payment && $order->payment->transaction_id)
                            <button type="button"
                                    id="btn-sync-status"
                                    class="inline-flex items-center gap-2 px-4 py-3 rounded-full font-bold text-[#0F1F17] bg-[#FAFAF6] hover:bg-[#C7CBB8]/35 border border-[#C7CBB8] transition text-sm cursor-pointer">
                                <span>Cek Status Pembayaran</span>
                            </button>
                        @endif

                        <button type="button"
                                id="btn-pay"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition text-sm cursor-pointer">
                            <span>Bayar Sekarang (Rp {{ number_format($order->total_price, 0, ',', '.') }})</span>
                        </button>
                    </div>
                @elseif ($order->status === 'paid')
                    @if ($order->eTicket)
                        <a href="{{ route('customer.e-tickets.show', $order->eTicket) }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition text-sm">
                            <span>Buka E-Ticket Resmi</span>
                        </a>
                    @else
                        <span class="text-xs text-[#1E3A2E] font-semibold">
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
            btnPay.innerHTML = '<span>Menghubungi Midtrans...</span>';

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

                window.snap.pay(data.snap_token, {
                    onSuccess: async function (result) {
                        btnPay.innerHTML = '<span>Memverifikasi status ke server...</span>';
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
                        btnPay.innerHTML = '<span>Menyinkronkan status...</span>';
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

        const btnSync = document.getElementById('btn-sync-status');
        if (btnSync) {
            btnSync.addEventListener('click', async function () {
                btnSync.disabled = true;
                const orig = btnSync.innerHTML;
                btnSync.innerHTML = '<span>Memeriksa ke Midtrans...</span>';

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
