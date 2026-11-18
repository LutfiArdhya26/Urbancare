<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PrioritasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $prioritas = $this->route('prioritas');

        return [
            'nama_prioritas' => [
                'required',
                'string',
                'max:30',
                Rule::unique('prioritas', 'nama_prioritas')->ignore($prioritas?->id_prioritas, 'id_prioritas'),
            ],
            'kriteria' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_prioritas.required' => 'Nama prioritas wajib diisi.',
            'nama_prioritas.max' => 'Nama prioritas maksimal 30 karakter.',
            'nama_prioritas.unique' => 'Nama prioritas sudah digunakan.',
            'kriteria.max' => 'Kriteria maksimal 500 karakter.',
        ];
    }
}
