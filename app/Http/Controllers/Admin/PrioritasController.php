<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PrioritasRequest;
use App\Models\Prioritas;
use Illuminate\Http\Request;

class PrioritasController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));

        $daftarPrioritas = Prioritas::query()
            ->when($cari !== '', fn ($q) => $q->where('nama_prioritas', 'like', '%'.$cari.'%'))
            ->orderBy('id_prioritas')
            ->paginate(10)
            ->withQueryString();

        return view('admin.prioritas.index', compact('daftarPrioritas', 'cari'));
    }

    public function create()
    {
        return view('admin.prioritas.create', ['prioritas' => new Prioritas]);
    }

    public function store(PrioritasRequest $request)
    {
        Prioritas::create($request->validated());

        return redirect()->route('admin.prioritas.index')
            ->with('sukses', 'Prioritas berhasil ditambahkan.');
    }

    public function edit(Prioritas $prioritas)
    {
        return view('admin.prioritas.edit', compact('prioritas'));
    }

    public function update(PrioritasRequest $request, Prioritas $prioritas)
    {
        $prioritas->update($request->validated());

        return redirect()->route('admin.prioritas.index')
            ->with('sukses', 'Prioritas berhasil diperbarui.');
    }

    public function destroy(Prioritas $prioritas)
    {
        // TODO: tolak jika prioritas dipakai laporan (setelah PBI-04)

        $prioritas->delete();

        return redirect()->route('admin.prioritas.index')
            ->with('sukses', 'Prioritas berhasil dihapus.');
    }
}
