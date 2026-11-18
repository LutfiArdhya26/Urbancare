<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UnitPenangananRequest;
use App\Models\KategoriMasalah;
use App\Models\UnitPenanganan;
use Illuminate\Http\Request;

class UnitPenangananController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $idKategori = trim((string) $request->query('kategori', ''));

        $daftarUnit = UnitPenanganan::query()
            ->with('kategori')
            ->when($cari !== '', fn ($q) => $q->where('nama_unit', 'like', '%'.$cari.'%'))
            ->when($idKategori !== '', fn ($q) => $q->where('id_kategori', $idKategori))
            ->orderBy('nama_unit')
            ->paginate(10)
            ->withQueryString();

        return view('admin.unit.index', [
            'daftarUnit' => $daftarUnit,
            'daftarKategori' => $this->daftarKategori(),
            'cari' => $cari,
            'idKategori' => $idKategori,
        ]);
    }

    public function create()
    {
        return view('admin.unit.create', [
            'unit' => new UnitPenanganan,
            'daftarKategori' => $this->daftarKategori(),
        ]);
    }

    public function store(UnitPenangananRequest $request)
    {
        UnitPenanganan::create($request->validated());

        return redirect()->route('admin.unit.index')
            ->with('sukses', 'Unit penanganan berhasil ditambahkan.');
    }

    public function edit(UnitPenanganan $unit)
    {
        return view('admin.unit.edit', [
            'unit' => $unit,
            'daftarKategori' => $this->daftarKategori(),
        ]);
    }

    public function update(UnitPenangananRequest $request, UnitPenanganan $unit)
    {
        $unit->update($request->validated());

        return redirect()->route('admin.unit.index')
            ->with('sukses', 'Unit penanganan berhasil diperbarui.');
    }

    public function destroy(UnitPenanganan $unit)
    {
        // TODO: tolak jika unit dipakai laporan (setelah PBI-04)

        $unit->delete();

        return redirect()->route('admin.unit.index')
            ->with('sukses', 'Unit penanganan berhasil dihapus.');
    }

    private function daftarKategori()
    {
        return KategoriMasalah::orderBy('nama_kategori')->get();
    }
}
