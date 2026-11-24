<?php

namespace App\Http\Requests\Customer;

use App\Models\SchoolPackage;
use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolApplicationRequest extends FormRequest
{
    /**
     * Hanya customer yang boleh mengirimkan pengajuan paket sekolah.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isCustomer();
    }

    /**
     * Aturan validasi dasar untuk pengajuan sekolah.
     */
    public function rules(): array
    {
        return [
            'school_package_id'  => ['required', 'integer', 'exists:school_packages,id'],
            'school_name'        => ['required', 'string', 'max:255'],
            'responsible_person' => ['required', 'string', 'max:255'],
            'visit_date'         => ['required', 'date', 'after_or_equal:today'],
            'participant_count'  => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Validasi lanjutan: memastikan jumlah peserta memenuhi batas minimum paket.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $packageId = $this->input('school_package_id');
            $count = (int) $this->input('participant_count');

            if ($packageId && $count > 0) {
                $package = SchoolPackage::find($packageId);
                if ($package && $count < $package->minimum_participants) {
                    $validator->errors()->add(
                        'participant_count',
                        "Jumlah peserta untuk paket '{$package->name}' minimal harus {$package->minimum_participants} orang (Anda menginput {$count} orang)."
                    );
                }
            }
        });
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'school_package_id.required'  => 'Pilihan paket kunjungan sekolah wajib dipilih.',
            'school_package_id.exists'    => 'Paket kunjungan sekolah yang dipilih tidak valid.',
            'school_name.required'        => 'Nama sekolah atau madrasah wajib diisi.',
            'school_name.max'             => 'Nama sekolah maksimal 255 karakter.',
            'responsible_person.required' => 'Nama guru penanggung jawab / koordinator wajib diisi.',
            'responsible_person.max'      => 'Nama penanggung jawab maksimal 255 karakter.',
            'visit_date.required'         => 'Rencana tanggal kunjungan wajib diisi.',
            'visit_date.date'             => 'Format tanggal kunjungan tidak valid.',
            'visit_date.after_or_equal'   => 'Rencana tanggal kunjungan tidak boleh di masa lalu (minimal hari ini).',
            'participant_count.required'  => 'Jumlah peserta siswa wajib diisi.',
            'participant_count.integer'   => 'Jumlah peserta harus berupa angka bulat.',
            'participant_count.min'       => 'Jumlah peserta minimal 1 orang.',
        ];
    }
}
