<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAspirasiSaranRequest;
use App\Models\AspirasiSaran;
use App\Models\Wilayah;
use Illuminate\Http\Request;

class AspirasiSaranController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $status = trim((string) $request->query('status', ''));

        if ($status !== '' && ! in_array($status, AspirasiSaran::DAFTAR_STATUS, true)) {
            $status = '';
        }

        $daftarAspirasi = AspirasiSaran::query()
            ->milik($request->user())
            ->with(['wilayah.induk', 'adminPenanggap'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('judul', 'like', '%'.$cari.'%')
                        ->orWhere('isi', 'like', '%'.$cari.'%');
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id_aspirasi')
            ->paginate(10)
            ->withQueryString();

        return view('warga.aspirasi.index', [
            'daftarAspirasi' => $daftarAspirasi,
            'daftarStatus' => AspirasiSaran::DAFTAR_STATUS,
            'cari' => $cari,
            'status' => $status,
        ]);
    }

    public function create()
    {
        return view('warga.aspirasi.create', [
            'daftarJenis' => AspirasiSaran::DAFTAR_JENIS,
            'daftarWilayah' => Wilayah::query()->kelurahan()->with('induk')->orderBy('nama_wilayah')->get(),
        ]);
    }

    public function store(StoreAspirasiSaranRequest $request)
    {
        AspirasiSaran::create([
            ...$request->validated(),
            'id_warga' => $request->user()->id_user,
            'status' => AspirasiSaran::STATUS_BARU,
        ]);

        return redirect()->route('warga.aspirasi.index')
            ->with('sukses', 'Aspirasi dan saran Anda berhasil dikirim.');
    }

    public function show(Request $request, AspirasiSaran $aspirasi)
    {
        abort_unless((int) $aspirasi->id_warga === (int) $request->user()->id_user, 403);

        $aspirasi->load(['wilayah.induk', 'adminPenanggap']);

        return view('warga.aspirasi.show', [
            'aspirasi' => $aspirasi,
        ]);
    }
}
