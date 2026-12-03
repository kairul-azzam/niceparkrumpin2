<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SchoolPackageRequest extends FormRequest
{
    /**
     * Pastikan hanya admin yang dapat mengirim request ini.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Aturan validasi tambah/edit paket kunjungan sekolah.
     */
    public function rules(): array
    {
        return [
            'name'                      => ['required', 'string', 'max:255'],
            'description'               => ['required', 'string'],
            'price_per_person'          => ['required', 'numeric', 'min:0'],
            'original_price_per_person' => ['nullable', 'numeric', 'min:0', 'gte:price_per_person'],
            'minimum_participants'      => ['required', 'integer', 'min:1'],
            'image'                     => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'image_position'            => ['nullable', 'string', 'max:30', 'regex:/^(\d{1,3}% \d{1,3}%|center|top|bottom|left|right)$/'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'name.required'                 => 'Nama paket sekolah wajib diisi.',
            'name.max'                      => 'Nama paket sekolah maksimal 255 karakter.',
            'description.required'          => 'Deskripsi paket sekolah wajib diisi.',
            'price_per_person.required'             => 'Harga per peserta wajib diisi.',
            'price_per_person.numeric'              => 'Harga per peserta harus berupa angka.',
            'price_per_person.min'                  => 'Harga per peserta tidak boleh bernilai negatif.',
            'original_price_per_person.numeric'      => 'Harga normal sebelum diskon harus berupa angka.',
            'original_price_per_person.min'          => 'Harga normal sebelum diskon tidak boleh bernilai negatif.',
            'original_price_per_person.gte'          => 'Harga sebelum diskon (harga coret) harus lebih besar atau sama dengan harga per peserta.',
            'minimum_participants.required' => 'Jumlah minimal peserta wajib diisi.',
            'minimum_participants.integer'  => 'Jumlah minimal peserta harus berupa bilangan bulat.',
            'minimum_participants.min'      => 'Jumlah minimal peserta sekurang-kurangnya 1 orang.',
            'image.image'                   => 'File yang diunggah harus berupa gambar.',
            'image.mimes'                   => 'Format gambar yang diperbolehkan hanya JPG, JPEG, PNG, atau WEBP.',
            'image.max'                     => 'Ukuran gambar maksimal adalah 2MB.',
        ];
    }
}
