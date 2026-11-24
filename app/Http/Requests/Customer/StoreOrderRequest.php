<?php

namespace App\Http\Requests\Customer;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Hanya pengguna login bertipe customer yang boleh memesan tiket.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isCustomer();
    }

    /**
     * Aturan validasi input pemesanan tiket.
     */
    public function rules(): array
    {
        return [
            // Tanggal kunjungan wajib diisi dan tidak boleh tanggal masa lalu
            'visit_date'        => ['required', 'date', 'after_or_equal:today'],
            'items'             => ['required', 'array', 'min:1'],
            'items.*.ticket_id' => ['required', 'integer', 'exists:tickets,id'],
            'items.*.quantity'  => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * Validasi tambahan setelah aturan dasar lolos:
     * 1. Pastikan minimal ada 1 tiket dengan quantity > 0.
     * 2. Pastikan quantity tidak melebihi stok tiket yang ada di database.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $items = $this->input('items', []);
            $totalQuantity = 0;

            foreach ($items as $index => $item) {
                $qty = (int) ($item['quantity'] ?? 0);
                $ticketId = $item['ticket_id'] ?? null;

                if ($qty > 0 && $ticketId) {
                    $totalQuantity += $qty;
                    $ticket = Ticket::find($ticketId);

                    if ($ticket && $qty > $ticket->stock) {
                        $validator->errors()->add(
                            "items.{$index}.quantity",
                            "Jumlah tiket {$ticket->name} melebihi sisa stok yang tersedia ({$ticket->stock} tiket)."
                        );
                    }
                }
            }

            if ($totalQuantity <= 0) {
                $validator->errors()->add(
                    'items',
                    'Anda harus memilih setidaknya 1 tiket dengan jumlah minimal 1 lembar.'
                );
            }
        });
    }

    /**
     * Pesan error validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'visit_date.required'           => 'Tanggal kunjungan wajib ditentukan.',
            'visit_date.date'               => 'Format tanggal kunjungan tidak valid.',
            'visit_date.after_or_equal'     => 'Tanggal kunjungan tidak boleh di masa lalu (minimal hari ini).',
            'items.required'                => 'Silakan pilih tiket yang ingin dipesan.',
            'items.array'                   => 'Format data tiket tidak valid.',
            'items.*.ticket_id.required'    => 'ID tiket wajib ada.',
            'items.*.ticket_id.exists'      => 'Tiket yang dipilih tidak ditemukan di sistem.',
            'items.*.quantity.required'     => 'Jumlah tiket wajib diisi.',
            'items.*.quantity.integer'      => 'Jumlah tiket harus berupa angka bulat.',
            'items.*.quantity.min'          => 'Jumlah tiket tidak boleh bernilai negatif.',
        ];
    }
}
