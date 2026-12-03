<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use App\Models\InventarisMaterial;
use Illuminate\Http\Request;

class InventarisMaterialController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', $request->query('search', '')));
        $statusStok = trim((string) $request->query('status', ''));
        $hanyaMenipis = $request->boolean('menipis');

        $daftarMaterial = InventarisMaterial::query()
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('nama_material', 'like', '%'.$cari.'%')
                        ->orWhere('satuan', 'like', '%'.$cari.'%');
                });
            })
            ->when($statusStok !== '', function ($q) use ($statusStok) {
                match ($statusStok) {
                    'tersedia' => $q->where('stok', '>', InventarisMaterial::BATAS_STOK_MENIPIS),
                    'menipis' => $q->whereBetween('stok', [1, InventarisMaterial::BATAS_STOK_MENIPIS]),
                    'habis' => $q->where('stok', 0),
                    default => null,
                };
            })
            ->when($statusStok === '' && $hanyaMenipis, fn ($q) => $q->where('stok', '<=', InventarisMaterial::BATAS_STOK_MENIPIS))
            ->orderBy('nama_material')
            ->paginate(10)
            ->withQueryString();

        return view('admin.inventaris.index', compact('daftarMaterial', 'cari', 'hanyaMenipis', 'statusStok'));
    }

    public function create()
    {
        return view('admin.inventaris.create', ['inventaris' => new InventarisMaterial(['stok' => 0])]);
    }

    public function store(StoreMaterialRequest $request)
    {
        InventarisMaterial::create($request->validated());

        return redirect()->route('admin.inventaris.index')
            ->with('sukses', 'Material berhasil ditambahkan.');
    }

    public function edit(InventarisMaterial $inventaris)
    {
        return view('admin.inventaris.edit', compact('inventaris'));
    }

    public function update(UpdateMaterialRequest $request, InventarisMaterial $inventaris)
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
