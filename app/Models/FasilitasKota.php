<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FasilitasKota extends Model
{
    use HasFactory;

    public const DAFTAR_JENIS = [
        'Jalan',
        'Penerangan Jalan',
        'Trotoar',
        'Drainase',
        'Taman',
        'Halte',
        'Fasilitas Umum Lainnya',
    ];

    protected $table = 'fasilitas_kota';

    protected $primaryKey = 'id_fasilitas';

    protected $fillable = ['id_wilayah', 'jenis', 'nama_fasilitas', 'alamat'];

    /**
     * Kelurahan tempat fasilitas berada.
     */
    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'id_wilayah', 'id_wilayah');
    }
}
