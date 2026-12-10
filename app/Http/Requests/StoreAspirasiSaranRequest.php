<?php

namespace App\Http\Requests;

use App\Models\AspirasiSaran;
use App\Models\Wilayah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAspirasiSaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'jenis' => ['required', 'string', Rule::in(AspirasiSaran::DAFTAR_JENIS)],
            'id_wilayah' => [
                'nullable',
                'integer',
                Rule::exists('wilayah', 'id_wilayah')->where('tingkat', Wilayah::TINGKAT_KELURAHAN),
            ],
            'isi' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul aspirasi atau saran wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'jenis.required' => 'Jenis masukan wajib dipilih.',
            'jenis.in' => 'Jenis masukan yang dipilih tidak valid.',
            'id_wilayah.exists' => 'Wilayah yang dipilih harus berupa kelurahan yang valid.',
            'isi.required' => 'Isi aspirasi atau saran wajib diisi.',
            'isi.min' => 'Isi aspirasi atau saran minimal 10 karakter.',
            'isi.max' => 'Isi aspirasi atau saran maksimal 3000 karakter.',
        ];
    }
}
