<?php

namespace App\Http\Requests;

use App\Models\Lampiran;
use App\Models\Laporan;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateLaporanRequest extends StoreLaporanRequest
{
    public function authorize(): bool
    {
        /** @var Laporan $laporan */
        $laporan = $this->route('laporan');

        // Laporan milik warga lain → 403.
        if ((int) $laporan->id_pelapor !== (int) $this->user()->id_user) {
            return false;
        }

        // Laporan yang sudah diproses admin → kembali ke daftar dengan pesan, bukan error validasi.
        if (! $laporan->bisaDiubahWarga()) {
            throw new HttpResponseException(
                redirect()->route('warga.laporan.index')->with('gagal', Laporan::PESAN_TIDAK_BISA_DIUBAH)
            );
        }

        return true;
    }

    public function rules(): array
    {
        /** @var Laporan $laporan */
        $laporan = $this->route('laporan');

        return array_merge(parent::rules(), [
            'foto' => ['nullable', 'array', 'max:3'],
            'foto.*' => ['file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'hapus_foto' => ['nullable', 'array'],
            'hapus_foto.*' => [
                Rule::exists('lampiran', 'id_lampiran')
                    ->where('id_laporan', $laporan->id_laporan)
                    ->where('jenis', Lampiran::JENIS_KERUSAKAN),
            ],
        ]);
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'hapus_foto.*.exists' => 'Foto yang akan dihapus tidak valid.',
        ]);
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['foto', 'hapus_foto', 'hapus_foto.*'])) {
                    return;
                }

                /** @var Laporan $laporan */
                $laporan = $this->route('laporan');

                $idLama = $laporan->fotoKerusakan()->pluck('id_lampiran')->map(fn ($id) => (int) $id);
                $jumlahDihapus = collect($this->input('hapus_foto', []))
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->intersect($idLama)
                    ->count();
                $jumlahBaru = count($this->file('foto', []) ?? []);

                $total = $idLama->count() - $jumlahDihapus + $jumlahBaru;

                if ($total < 1) {
                    $validator->errors()->add('foto', 'Laporan harus memiliki minimal 1 foto.');
                } elseif ($total > 3) {
                    $validator->errors()->add('foto', 'Laporan maksimal memiliki 3 foto.');
                }
            },
        ];
    }
}
