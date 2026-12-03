@php
    $isOrder = (bool) $eTicket->order;
    $owner = $isOrder ? $eTicket->order : $eTicket->schoolApplication;
    $user = $owner ? $owner->user : null;
    $visitDate = $owner ? $owner->visit_date : null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak E-Ticket {{ $eTicket->ticket_code }} - The Nice Park Rumpin</title>
    @vite(['resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
        body { background: #f5f5f4; padding: 24px; color: #1c1917; }
        .ticket-wrapper { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 2px solid #e7e5e4; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .ticket-header { background: #064e3b; color: #ffffff; padding: 24px; }
        .ticket-title { font-size: 20px; font-weight: 800; letter-spacing: -0.5px; }
        .ticket-sub { font-size: 12px; color: #a7f3d0; margin-top: 4px; }
        .ticket-code-box { margin-top: 16px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.2); }
        .ticket-code-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #6ee7b7; font-weight: 700; }
        .ticket-code { font-size: 26px; font-family: monospace; font-weight: 900; letter-spacing: 2px; }
        .ticket-body { padding: 24px; }
        .ticket-row { display: flex; gap: 20px; align-items: center; }
        .ticket-qr { width: 140px; text-align: center; }
        .ticket-qr img, .qr-print-img { width: 120px; height: 120px; border: 1px solid #d6d3d1; padding: 4px; border-radius: 8px; }
        .ticket-info { flex: 1; font-size: 12px; line-height: 1.6; }
        .info-group { margin-bottom: 12px; }
        .info-label { font-size: 10px; color: #78716c; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; }
        .info-val { font-size: 14px; font-weight: 700; color: #1c1917; }
        .info-highlight { color: #047857; font-size: 15px; font-weight: 800; }
        .ticket-terms { background: #f5f5f4; padding: 14px; border-radius: 8px; font-size: 10px; color: #57534e; margin-top: 16px; line-height: 1.5; }
        .ticket-footer { background: #e7e5e4; padding: 10px; text-align: center; font-size: 10px; color: #78716c; }
        .print-btn-bar { max-width: 600px; margin: 0 auto 16px auto; display: flex; justify-content: space-between; align-items: center; }
        .btn-print { background: #059669; color: white; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer; }
        .btn-print:hover { background: #047857; }
        @media print {
            body { background: #ffffff; padding: 0; }
            .print-btn-bar { display: none !important; }
            .ticket-wrapper { border: 1px solid #000000; box-shadow: none; border-radius: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="print-btn-bar">
        <span style="font-size: 12px; font-weight: 600; color: #44403c;">Dokumen Resmi E-Ticket</span>
        <button onclick="window.print()" class="btn-print">🖨️ Cetak / Simpan PDF</button>
    </div>

    <div class="ticket-wrapper">
        <div class="ticket-header">
            <div class="ticket-title">The Nice Park Rumpin</div>
            <div class="ticket-sub">Wisata Rekreasi Alam & Edukasi — Rumpin, Bogor</div>
            <div class="ticket-code-box">
                <div class="ticket-code-label">KODE E-TIKET RESMI</div>
                <div class="ticket-code">{{ $eTicket->ticket_code }}</div>
            </div>
        </div>

        <div class="ticket-body">
            <div class="ticket-row">
                <div class="ticket-qr">
                    <div data-qr-value="{{ $eTicket->ticket_code }}"
                         data-qr-size="240"
                         data-qr-img-class="qr-print-img"
                         style="display:flex;justify-content:center;">
                        <div style="width:120px;height:120px;border:1px solid #d6d3d1;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:10px;color:#78716c;">
                            Memuat QR...
                        </div>
                    </div>
                    <div style="font-size: 9px; color: #78716c; margin-top: 4px;">Pindai di Gerbang</div>
                </div>

                <div class="ticket-info">
                    <div class="info-group">
                        <div class="info-label">Nama Pemesan / Sekolah</div>
                        <div class="info-val">
                            @if ($isOrder)
                                {{ $user->name ?? 'Pengunjung Umum' }}
                            @else
                                {{ $eTicket->schoolApplication->school_name ?? '-' }}
                            @endif
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Jadwal Tanggal Kunjungan</div>
                        <div class="info-highlight">
                            {{ $visitDate ? \Carbon\Carbon::parse($visitDate)->translatedFormat('l, d F Y') : '-' }}
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Rincian Tiket / Rombongan</div>
                        <div class="info-val">
                            @if ($isOrder && $eTicket->order)
                                @foreach ($eTicket->order->orderDetails as $det)
                                    <div>{{ $det->quantity }}x {{ $det->ticket->name ?? 'Tiket' }}</div>
                                @endforeach
                            @elseif ($eTicket->schoolApplication)
                                <div>{{ $eTicket->schoolApplication->schoolPackage->name }} ({{ $eTicket->schoolApplication->participant_count }} Siswa)</div>
                            @endif
                        </div>
                    </div>

                    <div class="info-group" style="margin-bottom: 0;">
                        <div class="info-label">Waktu Diterbitkan</div>
                        <div style="font-size: 11px; color: #44403c;">{{ $eTicket->issued_at->format('d/m/Y H:i') }} WIB</div>
                    </div>
                </div>
            </div>

            <div class="ticket-terms">
                <strong>Ketentuan Masuk:</strong><br>
                1. Tiket ini merupakan bukti tanda masuk yang sah ke kawasan The Nice Park Rumpin.<br>
                2. Tunjukkan cetakan tiket ini kepada petugas loket untuk diverifikasi.<br>
                3. Berlaku satu kali pada tanggal kunjungan yang tertera.
            </div>
        </div>

        <div class="ticket-footer">
            No. Ref: {{ $isOrder ? 'ORD-' . $eTicket->order_id : 'SCH-' . $eTicket->school_application_id }} &bull; Sistem Ticketing The Nice Park Rumpin
        </div>
    </div>

    <script>
        // Otomatis membuka dialog print saat dibuka di tab baru (opsional)
        window.addEventListener('DOMContentLoaded', () => {
            // Uncomment jika ingin auto-print saat tab dibuka:
            // window.print();
        });
    </script>
</body>
</html>
