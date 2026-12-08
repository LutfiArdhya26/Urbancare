<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Lampiran extends Model
{
    use HasFactory;

    public const JENIS_KERUSAKAN = 'kerusakan';
    public const JENIS_BUKTI = 'bukti_penanganan';
    public const JENIS_INSPEKSI = 'inspeksi';

    protected $table = 'lampiran';

    protected $primaryKey = 'id_lampiran';

    public $timestamps = false;

    protected $fillable = ['id_laporan', 'id_progres', 'jenis', 'file_path', 'uploaded_at'];

    protected function casts(): array
    {
        return ['uploaded_at' => 'datetime'];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'id_laporan', 'id_laporan');
    }

    public function progres(): BelongsTo
    {
        return $this->belongsTo(ProgresPenanganan::class, 'id_progres', 'id_progres');
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => Storage::disk('public')->url($this->file_path));
    }
}
