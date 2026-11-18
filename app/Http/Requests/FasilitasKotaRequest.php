<?php

namespace App\Http\Requests;

use App\Models\FasilitasKota;
use App\Models\Wilayah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FasilitasKotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_fasilitas' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'string', Rule::in(FasilitasKota::DAFTAR_JENIS)],
            'id_wilayah' => [
                'required',
                Rule::exists('wilayah', 'id_wilayah')->where('tingkat', Wilayah::TINGKAT_KELURAHAN),
            ],
            'alamat' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_fasilitas.required' => 'Nama fasilitas wajib diisi.',
            'nama_fasilitas.max' => 'Nama fasilitas maksimal 100 karakter.',
            'jenis.required' => 'Jenis fasilitas wajib dipilih.',
            'jenis.in' => 'Jenis fasilitas tidak valid.',
            'id_wilayah.required' => 'Kelurahan wajib dipilih.',
            'id_wilayah.exists' => 'Kelurahan tidak valid. Pilih wilayah tingkat kelurahan.',
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',
        ];
    }
}
