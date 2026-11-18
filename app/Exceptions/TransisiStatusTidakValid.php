<?php

namespace App\Exceptions;

use App\Models\StatusLaporan;
use RuntimeException;

class TransisiStatusTidakValid extends RuntimeException
{
    public static function dari(int $dari, int $ke): self
    {
        $nama = fn (int $id): string => StatusLaporan::find($id)?->nama_status ?? "#{$id}";

        return new self(sprintf(
            'Laporan berstatus %s tidak dapat diubah menjadi %s.',
            $nama($dari),
            $nama($ke)
        ));
    }
}
