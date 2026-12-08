<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgresPenanganan extends Model
{
    use HasFactory;

    protected $table = 'progres_penanganan';

    protected $primaryKey = 'id_progres';

    protected $fillable = [
        'id_laporan',
        'id_petugas',
        'id_status',
        'catatan',
        'hasil_penanganan',
    ];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'id_laporan', 'id_laporan');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_user');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(StatusLaporan::class, 'id_status', 'id_status');
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(Lampiran::class, 'id_progres', 'id_progres');
    }

    public function fotoBukti(): HasMany
    {
        return $this->lampiran()->where('jenis', Lampiran::JENIS_BUKTI);
    }
}
