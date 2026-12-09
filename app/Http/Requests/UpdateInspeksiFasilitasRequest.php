<?php

namespace App\Http\Requests;

use App\Models\InspeksiFasilitas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInspeksiFasilitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        $pengguna = $this->user();
        if (! $pengguna?->isPetugas()) {
            return false;
        }

        $inspeksi = $this->route('inspeksi');
        if ($inspeksi instanceof InspeksiFasilitas && (int) $inspeksi->id_petugas !== (int) $pengguna->id_user) {
            return false;
        }

        return true;
    }

    public function rules(): array
    {
        return [
            'id_fasilitas' => [
                'required',
                'integer',
                Rule::exists('fasilitas_kota', 'id_fasilitas'),
            ],
            'tanggal_inspeksi' => ['required', 'date'],
            'kondisi' => [
                'required',
                'string',
                Rule::in(InspeksiFasilitas::DAFTAR_KONDISI),
            ],
            'catatan' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_fasilitas.required' => 'Fasilitas kota wajib dipilih.',
            'id_fasilitas.integer' => 'Fasilitas kota tidak valid.',
            'id_fasilitas.exists' => 'Fasilitas kota yang dipilih tidak ditemukan.',
            'tanggal_inspeksi.required' => 'Tanggal inspeksi wajib diisi.',
            'tanggal_inspeksi.date' => 'Format tanggal inspeksi tidak valid.',
            'kondisi.required' => 'Kondisi fasilitas wajib dipilih.',
            'kondisi.in' => 'Kondisi fasilitas yang dipilih tidak valid.',
            'catatan.required' => 'Catatan inspeksi wajib diisi.',
            'catatan.string' => 'Catatan inspeksi harus berupa teks.',
            'catatan.min' => 'Catatan inspeksi minimal 5 karakter.',
            'catatan.max' => 'Catatan inspeksi maksimal 2000 karakter.',
        ];
    }
}
