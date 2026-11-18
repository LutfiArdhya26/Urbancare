<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\InventarisMaterialRequest;
use App\Models\InventarisMaterial;
use Illuminate\Http\Request;

class InventarisMaterialController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $hanyaMenipis = $request->boolean('menipis');

        $daftarMaterial = InventarisMaterial::query()
            ->when($cari !== '', fn ($q) => $q->where('nama_material', 'like', '%'.$cari.'%'))
            ->when($hanyaMenipis, fn ($q) => $q->where('stok', '<=', InventarisMaterial::BATAS_STOK_MENIPIS))
            ->orderBy('nama_material')
            ->paginate(10)
            ->withQueryString();

        return view('admin.inventaris.index', compact('daftarMaterial', 'cari', 'hanyaMenipis'));
    }

    public function create()
    {
        return view('admin.inventaris.create', ['inventaris' => new InventarisMaterial(['stok' => 0])]);
    }

    public function store(InventarisMaterialRequest $request)
    {
        InventarisMaterial::create($request->validated());

        return redirect()->route('admin.inventaris.index')
            ->with('sukses', 'Material berhasil ditambahkan.');
    }

    public function edit(InventarisMaterial $inventaris)
    {
        return view('admin.inventaris.edit', compact('inventaris'));
    }

    public function update(InventarisMaterialRequest $request, InventarisMaterial $inventaris)
    {
        $inventaris->update($request->validated());

        return redirect()->route('admin.inventaris.index')
            ->with('sukses', 'Material berhasil diperbarui.');
    }

    public function destroy(InventarisMaterial $inventaris)
    {
        $inventaris->delete();

        return redirect()->route('admin.inventaris.index')
            ->with('sukses', 'Material berhasil dihapus.');
    }
}
