<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RejectSchoolApplicationRequest extends FormRequest
{
    /**
     * Hanya admin yang berhak menolak pengajuan sekolah.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Aturan validasi alasan penolakan.
     */
    public function rules(): array
    {
        return [
            // Alasan penolakan wajib diisi dan minimal 5 karakter agar penjelasannya jelas bagi pemohon
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi agar pihak sekolah memahami alasan pengajuan ditolak.',
            'rejection_reason.min'      => 'Alasan penolakan minimal 5 karakter.',
            'rejection_reason.max'      => 'Alasan penolakan maksimal 1000 karakter.',
        ];
    }
}
