<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::latest()->paginate(10);
        return view('admin.material.index', compact('materials'));
    }

    public function create()
    {
        return view('admin.material.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_material' => 'required|string|max:255',
            'satuan'        => 'required|string|max:50',
            'jumlah_stok'   => 'required|integer|min:0',
            'deskripsi'     => 'nullable|string',
        ]);

        Material::create($validated);
        return redirect()->route('admin.material.index')->with('success', 'Material berhasil ditambahkan.');
    }

    public function edit(Material $material)
    {
        return view('admin.material.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $validated = $request->validate([
            'nama_material' => 'required|string|max:255',
            'satuan'        => 'required|string|max:50',
            'jumlah_stok'   => 'required|integer|min:0',
            'deskripsi'     => 'nullable|string',
        ]);

        $material->update($validated);
        return redirect()->route('admin.material.index')->with('success', 'Material berhasil diperbarui.');
    }

    public function destroy(Material $material)
    {
        $material->delete();
        return redirect()->route('admin.material.index')->with('success', 'Material berhasil dihapus.');
    }
}