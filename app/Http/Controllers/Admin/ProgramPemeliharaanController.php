<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProgramPemeliharaanRequest;
use App\Models\FasilitasKota;
use App\Models\ProgramPemeliharaan;
use App\Models\UnitPenanganan;
use App\Models\Wilayah;
use Illuminate\Http\Request;

class ProgramPemeliharaanController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $status = trim((string) $request->query('status', ''));

        if ($status !== '' && ! in_array($status, ProgramPemeliharaan::DAFTAR_STATUS, true)) {
            $status = '';
        }

        $daftarProgram = ProgramPemeliharaan::query()
            ->with(['wilayah.induk', 'fasilitas', 'unit', 'admin'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('nama_program', 'like', '%'.$cari.'%')
                        ->orWhere('deskripsi', 'like', '%'.$cari.'%');
                });
            })
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id_program')
            ->paginate(10)
            ->withQueryString();

        return view('admin.program.index', [
            'daftarProgram' => $daftarProgram,
            'daftarStatus' => ProgramPemeliharaan::DAFTAR_STATUS,
            'cari' => $cari,
            'status' => $status,
        ]);
    }

    public function create()
    {
        return view('admin.program.create', $this->dataForm(new ProgramPemeliharaan));
    }

    public function store(ProgramPemeliharaanRequest $request)
    {
        ProgramPemeliharaan::create([
            ...$request->validated(),
            'id_admin' => $request->user()->id_user,
        ]);

        return redirect()->route('admin.program.index')
            ->with('sukses', 'Program pemeliharaan kota berhasil ditambahkan.');
    }

    public function show(ProgramPemeliharaan $program)
    {
        $program->load(['wilayah.induk', 'fasilitas', 'unit', 'admin']);

        return view('admin.program.show', [
            'program' => $program,
        ]);
    }

    public function edit(ProgramPemeliharaan $program)
    {
        return view('admin.program.edit', $this->dataForm($program->load(['wilayah', 'fasilitas', 'unit'])));
    }

    public function update(ProgramPemeliharaanRequest $request, ProgramPemeliharaan $program)
    {
        $program->update($request->validated());

        return redirect()->route('admin.program.index')
            ->with('sukses', 'Program pemeliharaan kota berhasil diperbarui.');
    }

    public function destroy(ProgramPemeliharaan $program)
    {
        $program->delete();

        return redirect()->route('admin.program.index')
            ->with('sukses', 'Program pemeliharaan kota berhasil dihapus.');
    }

    private function dataForm(ProgramPemeliharaan $program): array
    {
        return [
            'program' => $program,
            'daftarStatus' => ProgramPemeliharaan::DAFTAR_STATUS,
            'daftarWilayah' => Wilayah::query()->kelurahan()->with('induk')->orderBy('nama_wilayah')->get(),
            'daftarFasilitas' => FasilitasKota::orderBy('nama_fasilitas')->get(['id_fasilitas', 'id_wilayah', 'nama_fasilitas']),
            'daftarUnit' => UnitPenanganan::orderBy('nama_unit')->get(),
        ];
    }
}
