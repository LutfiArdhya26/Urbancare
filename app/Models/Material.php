<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = ['nama_material', 'satuan', 'jumlah_stok', 'deskripsi'];
}
