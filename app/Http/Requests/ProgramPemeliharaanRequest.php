<?php

namespace App\Http\Requests;

use App\Models\ProgramPemeliharaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProgramPemeliharaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_program' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:3000'],
            'id_wilayah' => ['nullable', 'integer', 'exists:wilayah,id_wilayah'],
            'id_fasilitas' => ['nullable', 'integer', 'exists:fasilitas_kota,id_fasilitas'],
            'id_unit' => ['required', 'integer', 'exists:unit_penanganan,id_unit'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', 'string', Rule::in(ProgramPemeliharaan::DAFTAR_STATUS)],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_program.required' => 'Nama program wajib diisi.',
            'nama_program.max' => 'Nama program maksimal 150 karakter.',
            'deskripsi.required' => 'Deskripsi program wajib diisi.',
            'deskripsi.min' => 'Deskripsi program minimal 10 karakter.',
            'id_wilayah.exists' => 'Wilayah yang dipilih tidak valid.',
            'id_fasilitas.exists' => 'Fasilitas kota yang dipilih tidak valid.',
            'id_unit.required' => 'Unit penanganan wajib dipilih.',
            'id_unit.exists' => 'Unit penanganan yang dipilih tidak valid.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'status.required' => 'Status program wajib dipilih.',
            'status.in' => 'Status program yang dipilih tidak valid.',
        ];
    }
}
