<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SelesaikanPenangananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'catatan' => ['required', 'string', 'min:10', 'max:2000'],
            'hasil_penanganan' => ['required', 'string', 'min:10', 'max:2000'],
            'foto' => ['required', 'array', 'min:1', 'max:3'],
            'foto.*' => ['file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan.required' => 'Catatan penyelesaian wajib diisi.',
            'catatan.min' => 'Catatan penyelesaian minimal 10 karakter.',
            'catatan.max' => 'Catatan penyelesaian maksimal 2000 karakter.',
            'hasil_penanganan.required' => 'Hasil penanganan wajib diisi.',
            'hasil_penanganan.min' => 'Hasil penanganan minimal 10 karakter.',
            'hasil_penanganan.max' => 'Hasil penanganan maksimal 2000 karakter.',
            'foto.required' => 'Minimal satu foto bukti penanganan wajib diunggah.',
            'foto.array' => 'Foto bukti tidak valid.',
            'foto.min' => 'Minimal satu foto bukti penanganan wajib diunggah.',
            'foto.max' => 'Foto bukti maksimal 3 file.',
            'foto.*.file' => 'Foto bukti gagal diunggah.',
            'foto.*.uploaded' => 'Foto bukti gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
            'foto.*.image' => 'File harus berupa gambar.',
            'foto.*.mimes' => 'Foto bukti harus berformat JPG, JPEG, atau PNG.',
            'foto.*.max' => 'Ukuran setiap foto bukti maksimal 2 MB.',
        ];
    }
}
