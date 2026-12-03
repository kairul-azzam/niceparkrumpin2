<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TicketRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class TicketController extends Controller
{
    /**
     * Menampilkan daftar semua tiket umum.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $perPage = $this->resolvePerPage($request, 10);

        $tickets = Ticket::withCount('orderDetails')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.tickets.index', compact('tickets', 'search', 'perPage'));
    }

    /**
     * Menampilkan formulir penambahan tiket baru.
     */
    public function create(): View
    {
        return view('admin.tickets.create');
    }

    /**
     * Menyimpan data tiket baru ke database.
     */
    public function store(TicketRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Proses unggah gambar jika ada
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/tickets'), $fileName);
            $validated['image'] = $fileName;
        }

        Ticket::create($validated);

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Tiket baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit tiket.
     */
    public function edit(Ticket $ticket): View
    {
        return view('admin.tickets.edit', compact('ticket'));
    }

    /**
     * Memperbarui data tiket di database.
     */
    public function update(TicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validated();

        // Proses unggah gambar baru jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($ticket->image && File::exists(public_path('images/tickets/' . $ticket->image))) {
                File::delete(public_path('images/tickets/' . $ticket->image));
            }

            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/tickets'), $fileName);
            $validated['image'] = $fileName;
        }

        $ticket->update($validated);

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Data tiket "' . $ticket->name . '" berhasil diperbarui.');
    }

    /**
     * Menghapus tiket dari database.
     */
    public function destroy(Ticket $ticket): RedirectResponse
    {
        // Pengecekan Integritas Data:
        // Jangan hapus tiket jika sudah pernah digunakan dalam pesanan pelanggan
        if ($ticket->orderDetails()->exists()) {
            return back()->with('error', 'Tiket ini tidak dapat dihapus karena sudah tercatat dalam riwayat pesanan pengunjung. Anda bisa mengubah stok menjadi 0 jika ingin menonaktifkannya.');
        }

        // Hapus berkas gambar jika ada
        if ($ticket->image && File::exists(public_path('images/tickets/' . $ticket->image))) {
            File::delete(public_path('images/tickets/' . $ticket->image));
        }

        $ticketName = $ticket->name;
        $ticket->delete();

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Tiket "' . $ticketName . '" berhasil dihapus.');
    }
}
