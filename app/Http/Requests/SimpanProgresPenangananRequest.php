<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SimpanProgresPenangananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'catatan' => ['required', 'string', 'min:10', 'max:2000'],
            'foto' => ['nullable', 'array', 'max:3'],
            'foto.*' => ['file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan.required' => 'Catatan progres wajib diisi.',
            'catatan.min' => 'Catatan progres minimal 10 karakter.',
            'catatan.max' => 'Catatan progres maksimal 2000 karakter.',
            'foto.array' => 'Foto bukti tidak valid.',
            'foto.max' => 'Foto bukti maksimal 3 file.',
            'foto.*.file' => 'Foto bukti gagal diunggah.',
            'foto.*.uploaded' => 'Foto bukti gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
            'foto.*.image' => 'File harus berupa gambar.',
            'foto.*.mimes' => 'Foto bukti harus berformat JPG, JPEG, atau PNG.',
            'foto.*.max' => 'Ukuran setiap foto bukti maksimal 2 MB.',
        ];
    }
}
