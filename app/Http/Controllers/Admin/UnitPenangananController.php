<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitPenanganan;
use Illuminate\Http\Request;

class UnitPenangananController extends Controller
{
    public function index()
    {
        $units = UnitPenanganan::latest()->paginate(10);
        return view('admin.unit-penanganan.index', compact('units'));
    }

    public function create()
    {
        return view('admin.unit-penanganan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_unit' => 'required|string|max:255',
            'kontak'    => 'required|string|max:50',
            'keterangan'=> 'nullable|string',
        ]);

        UnitPenanganan::create($validated);
        return redirect()->route('admin.unit-penanganan.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(UnitPenanganan $unitPenanganan)
    {
        return view('admin.unit-penanganan.edit', compact('unitPenanganan'));
    }

    public function update(Request $request, UnitPenanganan $unitPenanganan)
    {
        $validated = $request->validate([
            'nama_unit' => 'required|string|max:255',
            'kontak'    => 'required|string|max:50',
            'keterangan'=> 'nullable|string',
        ]);

        $unitPenanganan->update($validated);
        return redirect()->route('admin.unit-penanganan.index')->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(UnitPenanganan $unitPenanganan)
    {
        $unitPenanganan->delete();
        return redirect()->route('admin.unit-penanganan.index')->with('success', 'Unit berhasil dihapus.');
    }
}