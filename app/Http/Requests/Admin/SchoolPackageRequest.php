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
            'name'                 => ['required', 'string', 'max:255'],
            'description'          => ['required', 'string'],
            'price_per_person'     => ['required', 'numeric', 'min:0'],
            'minimum_participants' => ['required', 'integer', 'min:1'],
            'image'                => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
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
            'price_per_person.required'     => 'Harga per peserta wajib diisi.',
            'price_per_person.numeric'      => 'Harga per peserta harus berupa angka.',
            'price_per_person.min'          => 'Harga per peserta tidak boleh bernilai negatif.',
            'minimum_participants.required' => 'Jumlah minimal peserta wajib diisi.',
            'minimum_participants.integer'  => 'Jumlah minimal peserta harus berupa bilangan bulat.',
            'minimum_participants.min'      => 'Jumlah minimal peserta sekurang-kurangnya 1 orang.',
            'image.image'                   => 'File yang diunggah harus berupa gambar.',
            'image.mimes'                   => 'Format gambar yang diperbolehkan hanya JPG, JPEG, PNG, atau WEBP.',
            'image.max'                     => 'Ukuran gambar maksimal adalah 2MB.',
        ];
    }
}
