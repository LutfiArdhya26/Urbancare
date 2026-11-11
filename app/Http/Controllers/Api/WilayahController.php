<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wilayah;
use Illuminate\Http\JsonResponse;

class WilayahController extends Controller
{
    public function kelurahan(Wilayah $kecamatan): JsonResponse
    {
        abort_unless($kecamatan->isKecamatan(), 404);

        return response()->json(
            $kecamatan->kelurahan()
                ->orderBy('nama_wilayah')
                ->get(['id_wilayah', 'nama_wilayah'])
        );
    }
}
