<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminETicketController extends Controller
{
    /**
     * Menampilkan daftar semua E-Ticket yang sudah terbit di sistem.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('search', ''));
        $perPage = $this->resolvePerPage($request, 10);

        $eTicketsQuery = ETicket::with([
            'order.user',
            'order.orderDetails.ticket',
            'schoolApplication.user',
            'schoolApplication.schoolPackage'
        ])->latest('issued_at');

        if ($status && in_array($status, ['active', 'used', 'cancelled'], true)) {
            $eTicketsQuery->where('status', $status);
        }

        if ($search !== '') {
            $eTicketsQuery->where(function ($q) use ($search) {
                $q->where('ticket_code', 'like', "%{$search}%")
                  ->orWhereHas('order.user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('schoolApplication', function ($sq) use ($search) {
                      $sq->where('school_name', 'like', "%{$search}%")
                         ->orWhere('responsible_person', 'like', "%{$search}%");
                  });
            });
        }

        $eTickets = $eTicketsQuery->paginate($perPage)->withQueryString();

        return view('admin.e-tickets.index', compact('eTickets', 'status', 'search', 'perPage'));
    }

    /**
     * Halaman Scan QR Code E-Ticket (Kamera & Upload File QR).
     */
    public function scan(): View
    {
        return view('admin.e-tickets.scan');
    }

    /**
     * Mencari detail E-Ticket berdasarkan kode hasil scan QR.
     */
    public function lookup(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ticket_code' => ['required', 'string', 'max:100'],
        ]);

        $code = strtoupper(trim($validated['ticket_code']));

        $eTicket = ETicket::with($this->ticketRelations())
            ->where('ticket_code', $code)
            ->first();

        if (! $eTicket) {
            return response()->json([
                'found'   => false,
                'message' => "Tiket dengan kode {$code} tidak ditemukan di sistem.",
            ], 404);
        }

        return response()->json([
            'found'  => true,
            'ticket' => $this->formatTicketPayload($eTicket),
        ]);
    }

    /**
     * Memvalidasi & melakukan check-in E-Ticket menjadi berstatus 'used'.
     */
    public function checkin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ticket_code' => ['required', 'string', 'max:100'],
        ]);

        $code = strtoupper(trim($validated['ticket_code']));

        return DB::transaction(function () use ($code) {
            $eTicket = ETicket::where('ticket_code', $code)
                ->lockForUpdate()
                ->first();

            if (! $eTicket) {
                return response()->json([
                    'success' => false,
                    'message' => "Tiket dengan kode {$code} tidak ditemukan di sistem.",
                ], 404);
            }

            $eTicket->load($this->ticketRelations());

            if ($eTicket->status === ETicket::STATUS_USED) {
                return response()->json([
                    'success' => false,
                    'message' => "Tiket {$code} sudah pernah digunakan sebelumnya.",
                    'ticket'  => $this->formatTicketPayload($eTicket),
                ], 422);
            }

            if ($eTicket->status === ETicket::STATUS_CANCELLED) {
                return response()->json([
                    'success' => false,
                    'message' => "Tiket {$code} berstatus DIBATALKAN dan tidak dapat digunakan.",
                    'ticket'  => $this->formatTicketPayload($eTicket),
                ], 422);
            }

            $eTicket->update(['status' => ETicket::STATUS_USED]);

            return response()->json([
                'success' => true,
                'message' => "Check-in berhasil! Tiket {$code} telah divalidasi.",
                'ticket'  => $this->formatTicketPayload($eTicket->fresh($this->ticketRelations())),
            ]);
        });
    }

    /**
     * Mengubah status E-Ticket (misal: memvalidasi tiket masuk menjadi 'used' di loket pintu).
     */
    public function updateStatus(Request $request, ETicket $eTicket): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:active,used,cancelled'],
        ]);

        $eTicket->update(['status' => $request->input('status')]);

        return back()->with('success', "Status E-Ticket {$eTicket->ticket_code} berhasil diperbarui menjadi '{$eTicket->status}'.");
    }

    /**
     * Relasi E-Ticket yang dibutuhkan untuk tampilan & response JSON.
     *
     * @return array<int, string>
     */
    private function ticketRelations(): array
    {
        return [
            'order.user',
            'order.orderDetails.ticket',
            'schoolApplication.user',
            'schoolApplication.schoolPackage',
        ];
    }

    /**
     * Format data E-Ticket menjadi payload JSON terstruktur untuk scanner.
     *
     * @return array<string, mixed>
     */
    private function formatTicketPayload(ETicket $eTicket): array
    {
        $isOrder = (bool) $eTicket->order;
        $owner = $isOrder ? $eTicket->order : $eTicket->schoolApplication;
        $visitDate = $owner?->visit_date ? Carbon::parse($owner->visit_date) : null;

        $items = [];
        if ($isOrder && $eTicket->order) {
            foreach ($eTicket->order->orderDetails as $detail) {
                $items[] = "{$detail->quantity}x " . ($detail->ticket->name ?? 'Tiket');
            }
        } elseif ($eTicket->schoolApplication) {
            $pkgName = $eTicket->schoolApplication->schoolPackage->name ?? 'Paket Sekolah';
            $items[] = "{$pkgName} ({$eTicket->schoolApplication->participant_count} Siswa)";
        }

        return [
            'id'                => $eTicket->id,
            'ticket_code'       => $eTicket->ticket_code,
            'status'            => $eTicket->status,
            'type'              => $isOrder ? 'order' : 'school',
            'type_label'        => $isOrder ? 'Tiket Umum' : 'Rombongan Sekolah',
            'reference'         => $isOrder
                ? '#ORD-' . str_pad((string) $eTicket->order_id, 5, '0', STR_PAD_LEFT)
                : '#SCH-' . str_pad((string) $eTicket->school_application_id, 5, '0', STR_PAD_LEFT),
            'holder_name'       => $isOrder
                ? ($eTicket->order?->user?->name ?? 'Pengunjung Umum')
                : ($eTicket->schoolApplication?->school_name ?? '-'),
            'responsible_person' => $isOrder ? null : $eTicket->schoolApplication?->responsible_person,
            'visit_date'        => $visitDate?->format('Y-m-d'),
            'visit_date_label'  => $visitDate?->translatedFormat('l, d F Y') ?? '-',
            'is_visit_today'    => $visitDate?->isToday() ?? false,
            'is_visit_past'     => $visitDate ? ($visitDate->isPast() && ! $visitDate->isToday()) : false,
            'items'             => $items,
            'issued_at'         => $eTicket->issued_at->format('d/m/Y H:i') . ' WIB',
            'updated_at'        => $eTicket->updated_at?->format('d/m/Y H:i') . ' WIB',
        ];
    }
}
