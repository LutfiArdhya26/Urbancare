<?php

namespace App\Http\Requests;

use App\Models\JadwalPenanganan;
use App\Models\StatusLaporan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJadwalPenangananRequest extends FormRequest
{
    public function authorize(): bool
    {
        $pengguna = $this->user();
        if (! $pengguna?->isPetugas()) {
            return false;
        }

        $jadwal = $this->route('jadwal');
        if ($jadwal instanceof JadwalPenanganan && (int) $jadwal->id_petugas !== (int) $pengguna->id_user) {
            return false;
        }

        return true;
    }

    protected function prepareForValidation(): void
    {
        $waktuMulai = $this->input('waktu_mulai');

        if (is_string($waktuMulai) && preg_match('/^\d{2}:\d{2}:\d{2}$/', $waktuMulai)) {
            $this->merge(['waktu_mulai' => substr($waktuMulai, 0, 5)]);
        }
    }

    public function rules(): array
    {
        $jadwal = $this->route('jadwal');
        $idLaporanSaatIni = $jadwal instanceof JadwalPenanganan ? (int) $jadwal->id_laporan : null;

        return [
            'id_laporan' => [
                'required',
                'integer',
                Rule::exists('laporan', 'id_laporan')
                    ->where('id_petugas', $this->user()?->id_user)
                    ->where(function ($query) use ($idLaporanSaatIni) {
                        $query->whereIn('id_status', [
                            StatusLaporan::DITUGASKAN,
                            StatusLaporan::DIPROSES,
                        ]);

                        if ($idLaporanSaatIni !== null) {
                            $query->orWhere('id_laporan', $idLaporanSaatIni);
                        }
                    }),
            ],
            'tanggal_kunjungan' => ['required', 'date'],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'estimasi_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_kunjungan'],
            'rencana_tindakan' => ['required', 'string', 'min:5', 'max:2000'],
            'status' => [
                'required',
                'string',
                Rule::in(JadwalPenanganan::DAFTAR_STATUS),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'id_laporan.required' => 'Laporan penugasan wajib dipilih.',
            'id_laporan.integer' => 'Laporan penugasan tidak valid.',
            'id_laporan.exists' => 'Laporan yang dipilih tidak valid atau bukan penugasan Anda.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'waktu_mulai.date_format' => 'Format waktu mulai harus JJ:MM (contoh: 08:30).',
            'estimasi_selesai.date' => 'Format tanggal estimasi selesai tidak valid.',
            'estimasi_selesai.after_or_equal' => 'Estimasi selesai tidak boleh sebelum tanggal kunjungan.',
            'rencana_tindakan.required' => 'Rencana tindakan wajib diisi.',
            'rencana_tindakan.string' => 'Rencana tindakan harus berupa teks.',
            'rencana_tindakan.min' => 'Rencana tindakan minimal 5 karakter.',
            'rencana_tindakan.max' => 'Rencana tindakan maksimal 2000 karakter.',
            'status.required' => 'Status jadwal wajib dipilih.',
            'status.in' => 'Status jadwal yang dipilih tidak valid.',
        ];
    }
}
