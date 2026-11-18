<?php

namespace App\Http\Requests;

use App\Models\Wilayah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'id_kategori' => ['required', Rule::exists('kategori_masalah', 'id_kategori')],
            'id_kecamatan' => [
                'required',
                Rule::exists('wilayah', 'id_wilayah')->where('tingkat', Wilayah::TINGKAT_KECAMATAN),
            ],
            'id_wilayah' => [
                'required',
                Rule::exists('wilayah', 'id_wilayah')
                    ->where('tingkat', Wilayah::TINGKAT_KELURAHAN)
                    ->where('id_induk', $this->input('id_kecamatan')),
            ],
            'id_fasilitas' => [
                'nullable',
                Rule::exists('fasilitas_kota', 'id_fasilitas')
                    ->where('id_wilayah', $this->input('id_wilayah')),
            ],
            'deskripsi' => ['required', 'string', 'min:20', 'max:2000'],
            'alamat_lokasi' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'foto' => ['required', 'array', 'min:1', 'max:3'],
            'foto.*' => ['file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul laporan wajib diisi.',
            'judul.max' => 'Judul laporan maksimal 150 karakter.',
            'id_kategori.required' => 'Kategori masalah wajib dipilih.',
            'id_kategori.exists' => 'Kategori masalah tidak valid.',
            'id_kecamatan.required' => 'Kecamatan wajib dipilih.',
            'id_kecamatan.exists' => 'Kecamatan tidak valid.',
            'id_wilayah.required' => 'Kelurahan wajib dipilih.',
            'id_wilayah.exists' => 'Kelurahan tidak valid atau tidak berada di kecamatan yang dipilih.',
            'id_fasilitas.exists' => 'Fasilitas harus berada di kelurahan yang dipilih.',
            'deskripsi.required' => 'Deskripsi masalah wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 20 karakter.',
            'deskripsi.max' => 'Deskripsi maksimal 2000 karakter.',
            'alamat_lokasi.required' => 'Alamat lokasi wajib diisi.',
            'alamat_lokasi.max' => 'Alamat lokasi maksimal 255 karakter.',
            'latitude.required_with' => 'Latitude wajib diisi jika longitude diisi.',
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Latitude harus antara -90 dan 90.',
            'longitude.required_with' => 'Longitude wajib diisi jika latitude diisi.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus antara -180 dan 180.',
            'foto.required' => 'Minimal satu foto kerusakan wajib diunggah.',
            'foto.array' => 'Foto tidak valid.',
            'foto.min' => 'Minimal satu foto kerusakan wajib diunggah.',
            'foto.max' => 'Foto maksimal 3 file.',
            'foto.*.file' => 'Foto gagal diunggah.',
            'foto.*.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
            'foto.*.image' => 'File harus berupa gambar.',
            'foto.*.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
        ];
    }
}
