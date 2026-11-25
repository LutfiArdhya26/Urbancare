<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TugaskanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_petugas' => [
                'required',
                Rule::exists('users', 'id_user')->where('role', User::ROLE_PETUGAS),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'id_petugas.required' => 'Petugas wajib dipilih.',
            'id_petugas.exists' => 'Pengguna yang dipilih bukan petugas.',
        ];
    }
}
