<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FasilitasKotaRequest;
use App\Models\FasilitasKota;
use App\Models\Wilayah;
use Illuminate\Http\Request;

class FasilitasKotaController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $idKecamatan = trim((string) $request->query('kecamatan', ''));
        $jenis = trim((string) $request->query('jenis', ''));

        $daftarFasilitas = FasilitasKota::query()
            ->with('wilayah.induk')
            ->when($cari !== '', fn ($q) => $q->where('nama_fasilitas', 'like', '%'.$cari.'%'))
            ->when($idKecamatan !== '', fn ($q) => $q->whereHas(
                'wilayah', fn ($w) => $w->where('id_induk', $idKecamatan)
            ))
            ->when($jenis !== '', fn ($q) => $q->where('jenis', $jenis))
            ->orderBy('nama_fasilitas')
            ->paginate(10)
            ->withQueryString();

        return view('admin.fasilitas.index', [
            'daftarFasilitas' => $daftarFasilitas,
            'daftarKecamatan' => $this->daftarKecamatan(),
            'daftarJenis' => FasilitasKota::DAFTAR_JENIS,
            'cari' => $cari,
            'idKecamatan' => $idKecamatan,
            'jenis' => $jenis,
        ]);
    }

    public function create()
    {
        return view('admin.fasilitas.create', $this->dataForm(new FasilitasKota));
    }

    public function store(FasilitasKotaRequest $request)
    {
        FasilitasKota::create($request->validated());

        return redirect()->route('admin.fasilitas.index')
            ->with('sukses', 'Fasilitas kota berhasil ditambahkan.');
    }

    public function edit(FasilitasKota $fasilitas)
    {
        return view('admin.fasilitas.edit', $this->dataForm($fasilitas->load('wilayah')));
    }

    public function update(FasilitasKotaRequest $request, FasilitasKota $fasilitas)
    {
        $fasilitas->update($request->validated());

        return redirect()->route('admin.fasilitas.index')
            ->with('sukses', 'Fasilitas kota berhasil diperbarui.');
    }

    public function destroy(FasilitasKota $fasilitas)
    {
        // TODO: tolak jika fasilitas dipakai laporan/inspeksi/program

        $fasilitas->delete();

        return redirect()->route('admin.fasilitas.index')
            ->with('sukses', 'Fasilitas kota berhasil dihapus.');
    }

    private function daftarKecamatan()
    {
        return Wilayah::kecamatan()->orderBy('nama_wilayah')->get();
    }

    private function dataForm(FasilitasKota $fasilitas): array
    {
        return [
            'fasilitas' => $fasilitas,
            'daftarKecamatan' => $this->daftarKecamatan(),
            'daftarJenis' => FasilitasKota::DAFTAR_JENIS,
        ];
    }
}
