<?php

namespace App\Http\Requests;

use App\Models\Wilayah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WilayahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $idInduk = $this->input('id_induk');

        // Kecamatan tidak punya induk; string kosong dari form dianggap null.
        if ($this->input('tingkat') === Wilayah::TINGKAT_KECAMATAN || $idInduk === '') {
            $idInduk = null;
        }

        $this->merge(['id_induk' => $idInduk]);
    }

    public function rules(): array
    {
        /** @var Wilayah|null $wilayah */
        $wilayah = $this->route('wilayah');
        $adalahKelurahan = $this->input('tingkat') === Wilayah::TINGKAT_KELURAHAN;

        return [
            'nama_wilayah' => [
                'required',
                'string',
                'max:100',
                // Unik di dalam induk yang sama. Dicek manual karena unique index
                // MySQL tidak menangkap duplikat saat id_induk NULL (kecamatan).
                function (string $atribut, mixed $nilai, \Closure $gagal) use ($wilayah) {
                    $idInduk = $this->input('id_induk');

                    $duplikat = Wilayah::query()
                        ->where('nama_wilayah', $nilai)
                        ->when($idInduk === null, fn ($q) => $q->whereNull('id_induk'), fn ($q) => $q->where('id_induk', $idInduk))
                        ->when($wilayah, fn ($q) => $q->where('id_wilayah', '!=', $wilayah->id_wilayah))
                        ->exists();

                    if ($duplikat) {
                        $gagal($idInduk === null
                            ? 'Nama kecamatan sudah digunakan.'
                            : 'Nama kelurahan sudah digunakan di kecamatan ini.');
                    }
                },
            ],
            'tingkat' => [
                'required',
                Rule::in([Wilayah::TINGKAT_KECAMATAN, Wilayah::TINGKAT_KELURAHAN]),
                function (string $atribut, mixed $nilai, \Closure $gagal) use ($wilayah) {
                    if ($nilai === Wilayah::TINGKAT_KELURAHAN
                        && $wilayah?->isKecamatan()
                        && $wilayah->kelurahan()->exists()) {
                        $gagal('Kecamatan yang masih memiliki kelurahan tidak dapat diubah menjadi kelurahan.');
                    }
                },
            ],
            'id_induk' => $adalahKelurahan
                ? [
                    'required',
                    Rule::exists('wilayah', 'id_wilayah')->where('tingkat', Wilayah::TINGKAT_KECAMATAN),
                ]
                : ['nullable'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_wilayah.required' => 'Nama wilayah wajib diisi.',
            'nama_wilayah.max' => 'Nama wilayah maksimal 100 karakter.',
            'tingkat.required' => 'Tingkat wilayah wajib dipilih.',
            'tingkat.in' => 'Tingkat wilayah harus kecamatan atau kelurahan.',
            'id_induk.required' => 'Kecamatan induk wajib dipilih untuk kelurahan.',
            'id_induk.exists' => 'Kecamatan induk tidak valid; induk harus berupa kecamatan.',
        ];
    }
}
