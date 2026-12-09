<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UlasanPenanganan;
use Illuminate\Http\Request;

class UlasanPenangananController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $rating = trim((string) $request->query('rating', ''));

        if ($rating !== '' && ! in_array((int) $rating, [1, 2, 3, 4, 5], true)) {
            $rating = '';
        }

        $totalUlasan = UlasanPenanganan::count();
        $rataRataRating = $totalUlasan > 0
            ? round((float) UlasanPenanganan::avg('rating'), 2)
            : 0.0;

        $daftarUlasan = UlasanPenanganan::query()
            ->with(['laporan.kategori', 'laporan.wilayah', 'laporan.unit', 'warga'])
            ->when($rating !== '', fn ($q) => $q->where('rating', (int) $rating))
            ->when($cari !== '', function ($q) use ($cari) {
                if (preg_match('/^URB-\d{4}-(\d+)$/i', $cari, $cocok)) {
                    $q->where('id_laporan', (int) $cocok[1]);
                } else {
                    $q->where(function ($sub) use ($cari) {
                        $sub->where('komentar', 'like', '%'.$cari.'%')
                            ->orWhereHas('laporan', fn ($l) => $l->where('judul', 'like', '%'.$cari.'%'))
                            ->orWhereHas('warga', fn ($w) => $w->where('name', 'like', '%'.$cari.'%'));
                    });
                }
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id_ulasan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.ulasan.index', [
            'daftarUlasan' => $daftarUlasan,
            'totalUlasan' => $totalUlasan,
            'rataRataRating' => $rataRataRating,
            'cari' => $cari,
            'rating' => $rating,
        ]);
    }

    public function show(UlasanPenanganan $ulasan)
    {
        $ulasan->load([
            'laporan.kategori',
            'laporan.wilayah.induk',
            'laporan.unit',
            'laporan.petugas',
            'laporan.status',
            'warga',
        ]);

        return view('admin.ulasan.show', [
            'ulasan' => $ulasan,
        ]);
    }
}
