<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $idPetugas = $request->user()->id_user;

        $jumlahPerStatus = Laporan::query()
            ->where('id_petugas', $idPetugas)
            ->whereIn('id_status', [
                StatusLaporan::DITUGASKAN,
                StatusLaporan::DIPROSES,
                StatusLaporan::SELESAI,
            ])
            ->selectRaw('id_status, COUNT(*) as total')
            ->groupBy('id_status')
            ->pluck('total', 'id_status');

        $kartuStatus = [
            [
                'label' => 'Ditugaskan',
                'jumlah' => (int) ($jumlahPerStatus[StatusLaporan::DITUGASKAN] ?? 0),
                'warna' => StatusLaporan::warna(StatusLaporan::DITUGASKAN),
            ],
            [
                'label' => 'Diproses',
                'jumlah' => (int) ($jumlahPerStatus[StatusLaporan::DIPROSES] ?? 0),
                'warna' => StatusLaporan::warna(StatusLaporan::DIPROSES),
            ],
            [
                'label' => 'Selesai',
                'jumlah' => (int) ($jumlahPerStatus[StatusLaporan::SELESAI] ?? 0),
                'warna' => StatusLaporan::warna(StatusLaporan::SELESAI),
            ],
        ];

        $tugasAktif = Laporan::query()
            ->leftJoin('prioritas', 'laporan.id_prioritas', '=', 'prioritas.id_prioritas')
            ->select('laporan.*')
            ->with(['wilayah', 'prioritas', 'status'])
            ->where('laporan.id_petugas', $idPetugas)
            ->whereIn('laporan.id_status', [
                StatusLaporan::DITUGASKAN,
                StatusLaporan::DIPROSES,
            ])
            ->orderByRaw("CASE prioritas.nama_prioritas WHEN 'Tinggi' THEN 1 WHEN 'Sedang' THEN 2 WHEN 'Rendah' THEN 3 ELSE 4 END")
            ->orderBy('laporan.created_at')
            ->orderBy('laporan.id_laporan')
            ->limit(10)
            ->get();

        $jadwalTersedia = $this->jadwalPenangananTersedia();
        $jadwalTerdekat = collect();
        $laporanJadwal = collect();

        if ($jadwalTersedia) {
            $kelasJadwal = 'App\\Models\\JadwalPenanganan';

            $jadwalTerdekat = $kelasJadwal::query()
                ->where('id_petugas', $idPetugas)
                ->whereDate('tanggal_kunjungan', '>=', now()->toDateString())
                ->orderBy('tanggal_kunjungan')
                ->limit(5)
                ->get();

            $idLaporanJadwal = $jadwalTerdekat->pluck('id_laporan')->filter()->unique()->values();
            if ($idLaporanJadwal->isNotEmpty()) {
                $laporanJadwal = Laporan::query()
                    ->whereIn('id_laporan', $idLaporanJadwal)
                    ->get()
                    ->keyBy('id_laporan');
            }
        }

        return view('petugas.dashboard', [
            'kartuStatus' => $kartuStatus,
            'tugasAktif' => $tugasAktif,
            'jadwalTersedia' => $jadwalTersedia,
            'jadwalTerdekat' => $jadwalTerdekat,
            'laporanJadwal' => $laporanJadwal,
        ]);
    }

    private function jadwalPenangananTersedia(): bool
    {
        $kelasJadwal = 'App\\Models\\JadwalPenanganan';

        return class_exists($kelasJadwal)
            && Schema::hasTable('jadwal_penanganan')
            && Schema::hasColumns('jadwal_penanganan', [
                'id_laporan',
                'id_petugas',
                'tanggal_kunjungan',
                'estimasi_selesai',
            ]);
    }
}
