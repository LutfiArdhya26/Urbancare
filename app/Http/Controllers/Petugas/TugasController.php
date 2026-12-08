<?php

namespace App\Http\Controllers\Petugas;

use App\Exceptions\TransisiStatusTidakValid;
use App\Http\Controllers\Controller;
use App\Http\Requests\SelesaikanPenangananRequest;
use App\Http\Requests\SimpanProgresPenangananRequest;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use App\Services\ProgresPenangananService;
use Illuminate\Http\Request;
use InvalidArgumentException;

class TugasController extends Controller
{
    public function show(Request $request, Laporan $laporan)
    {
        $this->pastikanMilikPetugas($request, $laporan);

        $laporan->load([
            'pelapor',
            'kategori',
            'wilayah.induk',
            'fasilitas',
            'prioritas',
            'unit',
            'status',
            'fotoKerusakan',
            'fotoBukti',
            'progresPenanganan' => fn ($query) => $query
                ->with(['petugas', 'status', 'fotoBukti'])
                ->orderBy('created_at')
                ->orderBy('id_progres'),
        ]);

        $statusSekarang = (int) $laporan->id_status;

        return view('petugas.tugas.show', [
            'laporan' => $laporan,
            'bisaPerbaruiProgres' => in_array($statusSekarang, [
                StatusLaporan::DITUGASKAN,
                StatusLaporan::DIPROSES,
            ], true),
            'bisaSelesaikan' => $statusSekarang === StatusLaporan::DIPROSES,
        ]);
    }

    public function simpanProgres(
        SimpanProgresPenangananRequest $request,
        Laporan $laporan,
        ProgresPenangananService $service
    ) {
        $this->pastikanMilikPetugas($request, $laporan);

        try {
            $service->simpanProgres(
                $laporan,
                $request->user(),
                $request->validated('catatan'),
                $request->file('foto', []),
            );
        } catch (TransisiStatusTidakValid|InvalidArgumentException $e) {
            return redirect()->route('petugas.tugas.show', $laporan)
                ->with('gagal', $e->getMessage());
        }

        return redirect()->route('petugas.tugas.show', $laporan)
            ->with('sukses', "Progres penanganan laporan {$laporan->nomor_tiket} berhasil disimpan.");
    }

    public function selesaikan(
        SelesaikanPenangananRequest $request,
        Laporan $laporan,
        ProgresPenangananService $service
    ) {
        $this->pastikanMilikPetugas($request, $laporan);

        try {
            $service->selesaikan(
                $laporan,
                $request->user(),
                $request->validated('catatan'),
                $request->validated('hasil_penanganan'),
                $request->file('foto', []),
            );
        } catch (TransisiStatusTidakValid|InvalidArgumentException $e) {
            return redirect()->route('petugas.tugas.show', $laporan)
                ->with('gagal', $e->getMessage());
        }

        return redirect()->route('petugas.tugas.show', $laporan)
            ->with('sukses', "Penanganan laporan {$laporan->nomor_tiket} berhasil diselesaikan.");
    }

    private function pastikanMilikPetugas(Request $request, Laporan $laporan): void
    {
        if ((int) $laporan->id_petugas !== (int) $request->user()->id_user) {
            abort(403, 'Anda tidak memiliki akses ke tugas ini.');
        }
    }
}
