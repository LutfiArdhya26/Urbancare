<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UnitPenanganan extends Model
{
    use HasFactory;

    protected $table = 'unit_penanganan';

    protected $primaryKey = 'id_unit';

    protected $fillable = ['id_kategori', 'nama_unit', 'kontak', 'keterangan'];

    /**
     * Kategori masalah yang biasa ditangani unit ini.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriMasalah::class, 'id_kategori', 'id_kategori');
    }
}
