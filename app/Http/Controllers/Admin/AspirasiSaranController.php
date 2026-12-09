<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TanggapiAspirasiSaranRequest;
use App\Models\AspirasiSaran;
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

        $jumlahPerStatus = AspirasiSaran::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ringkasanStatus = [
            'total' => (int) $jumlahPerStatus->sum(),
            'baru' => (int) ($jumlahPerStatus[AspirasiSaran::STATUS_BARU] ?? 0),
            'ditinjau' => (int) ($jumlahPerStatus[AspirasiSaran::STATUS_DITINJAU] ?? 0),
            'ditindaklanjuti' => (int) ($jumlahPerStatus[AspirasiSaran::STATUS_DITINDAKLANJUTI] ?? 0),
            'selesai' => (int) ($jumlahPerStatus[AspirasiSaran::STATUS_SELESAI] ?? 0),
        ];

        $daftarAspirasi = AspirasiSaran::query()
            ->with(['warga', 'wilayah.induk', 'adminPenanggap'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('judul', 'like', '%'.$cari.'%')
                        ->orWhere('isi', 'like', '%'.$cari.'%')
                        ->orWhereHas('warga', fn ($w) => $w->where('name', 'like', '%'.$cari.'%'));
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id_aspirasi')
            ->paginate(10)
            ->withQueryString();

        return view('admin.aspirasi.index', [
            'daftarAspirasi' => $daftarAspirasi,
            'daftarStatus' => AspirasiSaran::DAFTAR_STATUS,
            'ringkasanStatus' => $ringkasanStatus,
            'cari' => $cari,
            'status' => $status,
        ]);
    }

    public function show(AspirasiSaran $aspirasi)
    {
        $aspirasi->load(['warga', 'wilayah.induk', 'adminPenanggap']);

        return view('admin.aspirasi.show', [
            'aspirasi' => $aspirasi,
            'daftarStatus' => AspirasiSaran::DAFTAR_STATUS,
        ]);
    }

    public function update(TanggapiAspirasiSaranRequest $request, AspirasiSaran $aspirasi)
    {
        $aspirasi->update([
            'status' => $request->validated('status'),
            'tanggapan_admin' => $request->validated('tanggapan_admin'),
            'id_admin_penanggap' => $request->user()->id_user,
            'ditanggapi_pada' => now(),
        ]);

        return redirect()->route('admin.aspirasi.show', $aspirasi)
            ->with('sukses', 'Tanggapan dan status aspirasi berhasil diperbarui.');
    }

    public function destroy(AspirasiSaran $aspirasi)
    {
        $aspirasi->delete();

        return redirect()->route('admin.aspirasi.index')
            ->with('sukses', 'Aspirasi dan saran berhasil dihapus.');
    }
}
