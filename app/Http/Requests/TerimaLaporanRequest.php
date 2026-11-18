<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TerimaLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kategori' => ['required', 'exists:kategori_masalah,id_kategori'],
            'id_prioritas' => ['required', 'exists:prioritas,id_prioritas'],
            'id_unit' => ['required', 'exists:unit_penanganan,id_unit'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists' => 'Kategori tidak valid.',
            'id_prioritas.required' => 'Prioritas wajib dipilih sebelum laporan diverifikasi.',
            'id_prioritas.exists' => 'Prioritas tidak valid.',
            'id_unit.required' => 'Unit penanganan wajib dipilih.',
            'id_unit.exists' => 'Unit penanganan tidak valid.',
        ];
    }
}
