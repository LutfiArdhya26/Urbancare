<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventarisMaterial extends Model
{
    use HasFactory;

    public const BATAS_STOK_MENIPIS = 5;

    protected $table = 'inventaris_material';

    protected $primaryKey = 'id_material';

    protected $fillable = ['nama_material', 'satuan', 'stok', 'keterangan'];

    protected $casts = [
        'stok' => 'integer',
    ];

    public function stokMenipis(): bool
    {
        return $this->stok <= self::BATAS_STOK_MENIPIS;
    }

    public function statusStok(): string
    {
        if ($this->stok <= 0) {
            return 'habis';
        }

        return $this->stok <= self::BATAS_STOK_MENIPIS ? 'menipis' : 'tersedia';
    }
}
