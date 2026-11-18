<?php

namespace App\Services;

use App\Exceptions\TransisiStatusTidakValid;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Satu-satunya tempat perubahan status laporan.
 *
 * Method transisi berikutnya ditambahkan oleh Rafli (`tugaskan`) dan Lutfi
 * (`mulaiProses`, `selesaikan`) dengan memanggil `ubahStatus()`.
 */
class StatusLaporanService
{
    public const TRANSISI = [
        StatusLaporan::MENUNGGU_VERIFIKASI => [StatusLaporan::DIVERIFIKASI, StatusLaporan::DITOLAK],
        StatusLaporan::DIVERIFIKASI => [StatusLaporan::DITUGASKAN],
        StatusLaporan::DITUGASKAN => [StatusLaporan::DIPROSES],
        StatusLaporan::DIPROSES => [StatusLaporan::SELESAI],
    ];

    public function bisaBerpindah(int $dari, int $ke): bool
    {
        return in_array($ke, self::TRANSISI[$dari] ?? [], true);
    }

    public function verifikasi(Laporan $laporan, User $admin, int $idKategori, int $idPrioritas, int $idUnit): Laporan
    {
        return $this->ubahStatus(
            $laporan,
            StatusLaporan::DIVERIFIKASI,
            $admin,
            'Laporan diverifikasi',
            [
                'id_kategori' => $idKategori,
                'id_prioritas' => $idPrioritas,
                'id_unit' => $idUnit,
            ],
        );
    }

    public function tolak(Laporan $laporan, User $admin, string $alasan): Laporan
    {
        return $this->ubahStatus(
            $laporan,
            StatusLaporan::DITOLAK,
            $admin,
            $alasan,
            ['alasan_penolakan' => $alasan],
        );
    }

    protected function ubahStatus(Laporan $laporan, int $ke, User $oleh, ?string $catatan = null, array $data = []): Laporan
    {
        $dari = (int) $laporan->id_status;

        if (! $this->bisaBerpindah($dari, $ke)) {
            throw TransisiStatusTidakValid::dari($dari, $ke);
        }

        DB::transaction(function () use ($laporan, $ke, $oleh, $catatan, $data) {
            $laporan->fill($data);
            $laporan->id_status = $ke;
            $laporan->save();

            $this->catatRiwayat($laporan, $oleh, $ke, $catatan);
            $this->kirimNotifikasi($laporan, $ke);
        });

        return $laporan->refresh();
    }

    protected function catatRiwayat(Laporan $laporan, User $oleh, int $idStatus, ?string $catatan): void
    {
        // Diisi oleh Lutfi (PBI-14, Sprint 3): simpan baris riwayat_laporan.
    }

    protected function kirimNotifikasi(Laporan $laporan, int $idStatus): void
    {
        // Diisi oleh Farhan (PBI-13, Sprint 3): kirim notifikasi ke warga/petugas.
    }
}
