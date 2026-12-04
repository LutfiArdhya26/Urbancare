<?php

namespace App\Http\Requests;

use App\Models\InventarisMaterial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $inventaris = $this->route('inventaris') ?? $this->route('material');
        $idMaterial = $inventaris instanceof InventarisMaterial ? $inventaris->getKey() : $inventaris;

        return [
            'nama_material' => [
                'required',
                'string',
                'max:100',
                Rule::unique('inventaris_material', 'nama_material')->ignore($idMaterial, 'id_material'),
            ],
            'satuan' => ['required', 'string', 'max:20'],
            // Batas atas = kapasitas kolom unsignedInteger di MySQL.
            'stok' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_material.required' => 'Nama material wajib diisi.',
            'nama_material.string' => 'Nama material harus berupa teks.',
            'nama_material.max' => 'Nama material maksimal 100 karakter.',
            'nama_material.unique' => 'Nama material sudah digunakan.',
            'satuan.required' => 'Satuan wajib diisi.',
            'satuan.string' => 'Satuan harus berupa teks.',
            'satuan.max' => 'Satuan maksimal 20 karakter.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'stok.max' => 'Stok terlalu besar.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
        ];
    }
}
