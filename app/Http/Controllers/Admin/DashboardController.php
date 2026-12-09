<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMasalah;
use App\Models\Laporan;
use App\Models\ProgramPemeliharaan;
use App\Models\StatusLaporan;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahPerStatus = Laporan::query()
            ->selectRaw('id_status, COUNT(*) as total')
            ->groupBy('id_status')
            ->pluck('total', 'id_status');

        $totalLaporan = (int) $jumlahPerStatus->sum();
        $menungguVerifikasi = (int) ($jumlahPerStatus[StatusLaporan::MENUNGGU_VERIFIKASI] ?? 0);
        $diverifikasi = (int) ($jumlahPerStatus[StatusLaporan::DIVERIFIKASI] ?? 0);
        $ditugaskan = (int) ($jumlahPerStatus[StatusLaporan::DITUGASKAN] ?? 0);
        $diproses = (int) ($jumlahPerStatus[StatusLaporan::DIPROSES] ?? 0);
        $selesai = (int) ($jumlahPerStatus[StatusLaporan::SELESAI] ?? 0);
        $ditolak = (int) ($jumlahPerStatus[StatusLaporan::DITOLAK] ?? 0);

        $ringkasanLaporan = [
            'total' => $totalLaporan,
            'menunggu_verifikasi' => $menungguVerifikasi,
            'diverifikasi' => $diverifikasi,
            'ditugaskan' => $ditugaskan,
            'diproses' => $diproses,
            'dalam_penanganan' => $ditugaskan + $diproses,
            'selesai' => $selesai,
            'ditolak' => $ditolak,
        ];

        $distribusiStatus = StatusLaporan::query()
            ->orderBy('id_status')
            ->get()
            ->map(function (StatusLaporan $status) use ($jumlahPerStatus, $totalLaporan) {
                $jumlah = (int) ($jumlahPerStatus[$status->id_status] ?? 0);

                return [
                    'id_status' => (int) $status->id_status,
                    'nama_status' => $status->nama_status,
                    'warna' => StatusLaporan::warna((int) $status->id_status),
                    'jumlah' => $jumlah,
                    'persentase' => $totalLaporan > 0 ? round(($jumlah / $totalLaporan) * 100, 1) : 0.0,
                ];
            });

        $distribusiKategori = KategoriMasalah::query()
            ->leftJoin('laporan', 'kategori_masalah.id_kategori', '=', 'laporan.id_kategori')
            ->selectRaw('kategori_masalah.id_kategori, kategori_masalah.nama_kategori, COUNT(laporan.id_laporan) as total')
            ->groupBy('kategori_masalah.id_kategori', 'kategori_masalah.nama_kategori')
            ->orderByDesc('total')
            ->orderBy('kategori_masalah.nama_kategori')
            ->get();

        $laporanTerbaru = Laporan::query()
            ->with(['pelapor', 'kategori', 'wilayah', 'status', 'prioritas'])
            ->orderByDesc('created_at')
            ->orderByDesc('id_laporan')
            ->limit(5)
            ->get();

        $jumlahProgramPerStatus = ProgramPemeliharaan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ringkasanProgram = [
            'total' => (int) $jumlahProgramPerStatus->sum(),
            'terjadwal' => (int) ($jumlahProgramPerStatus[ProgramPemeliharaan::STATUS_TERJADWAL] ?? 0),
            'berjalan' => (int) ($jumlahProgramPerStatus[ProgramPemeliharaan::STATUS_BERJALAN] ?? 0),
            'selesai' => (int) ($jumlahProgramPerStatus[ProgramPemeliharaan::STATUS_SELESAI] ?? 0),
            'ditunda' => (int) ($jumlahProgramPerStatus[ProgramPemeliharaan::STATUS_DITUNDA] ?? 0),
        ];

        $programTerbaru = ProgramPemeliharaan::query()
            ->with(['unit', 'wilayah', 'fasilitas'])
            ->orderByRaw("CASE status WHEN 'Berjalan' THEN 1 WHEN 'Terjadwal' THEN 2 WHEN 'Ditunda' THEN 3 ELSE 4 END")
            ->orderBy('tanggal_mulai')
            ->orderByDesc('id_program')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'ringkasanLaporan' => $ringkasanLaporan,
            'distribusiStatus' => $distribusiStatus,
            'distribusiKategori' => $distribusiKategori,
            'laporanTerbaru' => $laporanTerbaru,
            'ringkasanProgram' => $ringkasanProgram,
            'programTerbaru' => $programTerbaru,
        ]);
    }
}
