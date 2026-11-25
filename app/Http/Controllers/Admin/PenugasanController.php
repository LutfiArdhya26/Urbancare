<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\TransisiStatusTidakValid;
use App\Http\Controllers\Controller;
use App\Http\Requests\TugaskanRequest;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use App\Models\User;
use App\Services\StatusLaporanService;
use Illuminate\Http\Request;

class PenugasanController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'belum') === 'sudah' ? 'sudah' : 'belum';
        $statusTab = $tab === 'sudah' ? StatusLaporan::DITUGASKAN : StatusLaporan::DIVERIFIKASI;
        $cari = trim((string) $request->query('cari', ''));

        $daftarLaporan = Laporan::query()
            ->leftJoin('prioritas', 'laporan.id_prioritas', '=', 'prioritas.id_prioritas')
            ->select('laporan.*')
            ->with(['kategori', 'wilayah', 'prioritas', 'unit', 'petugas'])
            ->where('laporan.id_status', $statusTab)
            ->when($cari !== '', function ($q) use ($cari) {
                if (preg_match('/^URB-\d{4}-(\d{4})$/i', $cari, $cocok)) {
                    $q->where('laporan.id_laporan', (int) $cocok[1]);
                } else {
                    $q->where('laporan.judul', 'like', '%'.$cari.'%');
                }
            })
            ->orderByRaw("CASE prioritas.nama_prioritas WHEN 'Tinggi' THEN 1 WHEN 'Sedang' THEN 2 WHEN 'Rendah' THEN 3 ELSE 4 END")
            ->orderBy('laporan.created_at')
            ->orderBy('laporan.id_laporan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.penugasan.index', [
            'daftarLaporan' => $daftarLaporan,
            'tab' => $tab,
            'cari' => $cari,
        ]);
    }

    public function show(Laporan $laporan)
    {
        $laporan->load(['kategori', 'wilayah.induk', 'prioritas', 'unit', 'status', 'petugas']);

        $statusSekarang = (int) $laporan->id_status;
        $bisaDitugaskan = in_array($statusSekarang, [
            StatusLaporan::DIVERIFIKASI,
            StatusLaporan::DITUGASKAN,
        ], true);
        $sudahDitugaskan = $statusSekarang === StatusLaporan::DITUGASKAN;

        $daftarPetugas = User::query()
            ->where('role', User::ROLE_PETUGAS)
            ->select('users.*')
            ->selectSub(
                Laporan::query()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('id_petugas', 'users.id_user')
                    ->whereIn('id_status', [StatusLaporan::DITUGASKAN, StatusLaporan::DIPROSES]),
                'tugas_aktif_count'
            )
            ->orderBy('name')
            ->get();

        return view('admin.penugasan.show', [
            'laporan' => $laporan,
            'daftarPetugas' => $daftarPetugas,
            'bisaDitugaskan' => $bisaDitugaskan,
            'sudahDitugaskan' => $sudahDitugaskan,
        ]);
    }

    public function simpan(TugaskanRequest $request, Laporan $laporan, StatusLaporanService $service)
    {
        $petugas = User::findOrFail((int) $request->validated('id_petugas'));
        $sedangMengganti = (int) $laporan->id_status === StatusLaporan::DITUGASKAN;
        $petugasSama = $sedangMengganti && (int) $laporan->id_petugas === (int) $petugas->id_user;

        try {
            $laporanTerbaru = $service->tugaskan($laporan, $request->user(), $petugas);
        } catch (TransisiStatusTidakValid $e) {
            return redirect()->route('admin.penugasan.show', $laporan)
                ->with('gagal', $e->getMessage());
        }

        if ($petugasSama) {
            return redirect()->route('admin.penugasan.show', $laporanTerbaru)
                ->with('sukses', 'Laporan ini sudah ditugaskan kepada petugas tersebut.');
        }

        $pesan = $sedangMengganti
            ? "Petugas laporan {$laporanTerbaru->nomor_tiket} diganti menjadi {$petugas->name}."
            : "Laporan {$laporanTerbaru->nomor_tiket} ditugaskan kepada {$petugas->name}.";

        return redirect()->route('admin.penugasan.index')
            ->with('sukses', $pesan);
    }
}
