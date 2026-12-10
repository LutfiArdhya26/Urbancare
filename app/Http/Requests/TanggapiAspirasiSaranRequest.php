<?php

namespace App\Http\Requests;

use App\Models\AspirasiSaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TanggapiAspirasiSaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(AspirasiSaran::DAFTAR_STATUS)],
            'tanggapan_admin' => ['required', 'string', 'min:5', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status aspirasi wajib dipilih.',
            'status.in' => 'Status aspirasi yang dipilih tidak valid.',
            'tanggapan_admin.required' => 'Tanggapan resmi admin wajib diisi.',
            'tanggapan_admin.min' => 'Tanggapan resmi admin minimal 5 karakter.',
            'tanggapan_admin.max' => 'Tanggapan resmi admin maksimal 3000 karakter.',
        ];
    }
}
