<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUlasanPenangananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Rating penanganan wajib dipilih.',
            'rating.integer' => 'Rating harus berupa angka bulat.',
            'rating.between' => 'Rating harus berada di antara 1 sampai 5.',
            'komentar.required' => 'Komentar ulasan wajib diisi.',
            'komentar.min' => 'Komentar ulasan minimal 5 karakter.',
            'komentar.max' => 'Komentar ulasan maksimal 2000 karakter.',
        ];
    }
}
