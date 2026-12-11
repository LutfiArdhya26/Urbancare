<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUlasanPenangananRequest;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use App\Models\UlasanPenanganan;
use Illuminate\Http\Request;

class UlasanPenangananController extends Controller
{
    public function index(Request $request)
    {
        $warga = $request->user();

        $laporanSiapDiulas = Laporan::query()
            ->milik($warga)
            ->where('id_status', StatusLaporan::SELESAI)
            ->whereDoesntHave('ulasan')
            ->with(['kategori', 'wilayah', 'unit'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id_laporan')
            ->paginate(6, ['*'], 'halaman_laporan')
            ->withQueryString();

        $daftarUlasan = UlasanPenanganan::query()
            ->where('id_warga', $warga->id_user)
            ->with(['laporan.kategori', 'laporan.wilayah', 'laporan.unit'])
            ->orderByDesc('created_at')
            ->orderByDesc('id_ulasan')
            ->paginate(10)
            ->withQueryString();

        return view('warga.ulasan.index', [
            'laporanSiapDiulas' => $laporanSiapDiulas,
            'daftarUlasan' => $daftarUlasan,
        ]);
    }

    public function create(Request $request, Laporan $laporan)
    {
        if ($penolakan = $this->validasiBisaDiulas($request, $laporan)) {
            return $penolakan;
        }

        $laporan->load(['kategori', 'wilayah.induk', 'unit', 'petugas', 'status']);

        return view('warga.ulasan.create', [
            'laporan' => $laporan,
        ]);
    }

    public function store(StoreUlasanPenangananRequest $request, Laporan $laporan)
    {
        if ($penolakan = $this->validasiBisaDiulas($request, $laporan)) {
            return $penolakan;
        }

        UlasanPenanganan::create([
            'id_laporan' => $laporan->id_laporan,
            'id_warga' => $request->user()->id_user,
            'rating' => (int) $request->validated('rating'),
            'komentar' => $request->validated('komentar'),
        ]);

        return redirect()->route('warga.ulasan.index')
            ->with('sukses', 'Terima kasih, ulasan untuk laporan '.$laporan->nomor_tiket.' berhasil disimpan.');
    }

    public function edit(Request $request, UlasanPenanganan $ulasan)
    {
        $this->pastikanMilikWarga($request, $ulasan);

        $ulasan->load(['laporan.kategori', 'laporan.wilayah.induk', 'laporan.unit', 'laporan.petugas']);

        return view('warga.ulasan.edit', [
            'ulasan' => $ulasan,
            'laporan' => $ulasan->laporan,
        ]);
    }

    public function update(StoreUlasanPenangananRequest $request, UlasanPenanganan $ulasan)
    {
        $this->pastikanMilikWarga($request, $ulasan);

        $ulasan->update([
            'rating' => (int) $request->validated('rating'),
            'komentar' => $request->validated('komentar'),
        ]);

        return redirect()->route('warga.ulasan.index')
            ->with('sukses', 'Ulasan untuk laporan '.$ulasan->laporan?->nomor_tiket.' berhasil diperbarui.');
    }

    public function destroy(Request $request, UlasanPenanganan $ulasan)
    {
        $this->pastikanMilikWarga($request, $ulasan);

        $nomorTiket = $ulasan->laporan?->nomor_tiket;
        $ulasan->delete();

        return redirect()->route('warga.ulasan.index')
            ->with('sukses', 'Ulasan untuk laporan '.$nomorTiket.' berhasil dihapus.');
    }

    private function pastikanMilikWarga(Request $request, UlasanPenanganan $ulasan): void
    {
        abort_unless((int) $ulasan->id_warga === (int) $request->user()->id_user, 403);
    }

    private function validasiBisaDiulas(Request $request, Laporan $laporan)
    {
        abort_unless((int) $laporan->id_pelapor === (int) $request->user()->id_user, 403);

        if ((int) $laporan->id_status !== StatusLaporan::SELESAI) {
            return redirect()->route('warga.ulasan.index')
                ->with('gagal', 'Ulasan hanya dapat diberikan untuk laporan yang sudah berstatus Selesai.');
        }

        if ($laporan->ulasan()->exists()) {
            return redirect()->route('warga.ulasan.index')
                ->with('gagal', 'Laporan '.$laporan->nomor_tiket.' sudah pernah diberikan ulasan.');
        }

        return null;
    }
}
