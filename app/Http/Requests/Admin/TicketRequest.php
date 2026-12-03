<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
{
    /**
     * Pastikan hanya admin yang dapat mengirim request ini.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Aturan validasi untuk tambah/edit tiket umum.
     */
    public function rules(): array
    {
        $rules = [
            'name'           => ['required', 'string', 'max:255'],
            'description'    => ['required', 'string'],
            'price'          => ['required', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0', 'gte:price'],
            'stock'          => ['required', 'integer', 'min:0'],
            'image'          => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'], // Maks 2MB
            'image_position' => ['nullable', 'string', 'max:30', 'regex:/^(\d{1,3}% \d{1,3}%|center|top|bottom|left|right)$/'],
        ];

        return $rules;
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia yang ramah.
     */
    public function messages(): array
    {
        return [
            'name.required'        => 'Nama tiket wajib diisi.',
            'name.max'             => 'Nama tiket maksimal 255 karakter.',
            'description.required' => 'Deskripsi tiket wajib diisi.',
            'price.required'              => 'Harga tiket wajib diisi.',
            'price.numeric'               => 'Harga tiket harus berupa angka.',
            'price.min'                   => 'Harga tiket tidak boleh bernilai negatif.',
            'original_price.numeric'      => 'Harga sebelum diskon harus berupa angka.',
            'original_price.min'          => 'Harga sebelum diskon tidak boleh bernilai negatif.',
            'original_price.gte'          => 'Harga sebelum diskon (harga coret) harus lebih besar atau sama dengan harga tiket jual.',
            'stock.required'       => 'Jumlah stok tiket wajib diisi.',
            'stock.integer'        => 'Jumlah stok harus berupa bilangan bulat.',
            'stock.min'            => 'Jumlah stok tidak boleh bernilai negatif.',
            'image.image'          => 'File yang diunggah harus berupa gambar.',
            'image.mimes'          => 'Format gambar yang diperbolehkan hanya JPG, JPEG, PNG, atau WEBP.',
            'image.max'            => 'Ukuran gambar maksimal adalah 2MB.',
        ];
    }
}
