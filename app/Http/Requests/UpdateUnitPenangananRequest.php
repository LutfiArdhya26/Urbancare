<?php

namespace App\Http\Requests;

use App\Models\UnitPenanganan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitPenangananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $unit = $this->route('unit') ?? $this->route('unit_penanganan');
        $idUnit = $unit instanceof UnitPenanganan ? $unit->getKey() : $unit;

        return [
            'nama_unit' => [
                'required',
                'string',
                'max:100',
                Rule::unique('unit_penanganan', 'nama_unit')->ignore($idUnit, 'id_unit'),
            ],
            'id_kategori' => ['nullable', Rule::exists('kategori_masalah', 'id_kategori')],
            'kontak' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_unit.required' => 'Nama unit wajib diisi.',
            'nama_unit.string' => 'Nama unit harus berupa teks.',
            'nama_unit.max' => 'Nama unit maksimal 100 karakter.',
            'nama_unit.unique' => 'Nama unit sudah digunakan.',
            'id_kategori.exists' => 'Kategori tidak valid.',
            'kontak.string' => 'Kontak harus berupa teks.',
            'kontak.max' => 'Kontak maksimal 50 karakter.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
        ];
    }
}
