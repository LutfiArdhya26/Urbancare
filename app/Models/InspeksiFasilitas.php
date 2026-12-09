<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspeksiFasilitas extends Model
{
    use HasFactory;

    public const KONDISI_BAIK = 'Baik';
    public const KONDISI_PERLU_PEMELIHARAAN = 'Perlu Pemeliharaan';
    public const KONDISI_RUSAK_RINGAN = 'Rusak Ringan';
    public const KONDISI_RUSAK_BERAT = 'Rusak Berat';

    public const DAFTAR_KONDISI = [
        self::KONDISI_BAIK,
        self::KONDISI_PERLU_PEMELIHARAAN,
        self::KONDISI_RUSAK_RINGAN,
        self::KONDISI_RUSAK_BERAT,
    ];

    protected $table = 'inspeksi_fasilitas';

    protected $primaryKey = 'id_inspeksi';

    protected $fillable = [
        'id_fasilitas',
        'id_petugas',
        'tanggal_inspeksi',
        'kondisi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_inspeksi' => 'date',
        ];
    }

    public function fasilitas(): BelongsTo
    {
        return $this->belongsTo(FasilitasKota::class, 'id_fasilitas', 'id_fasilitas');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_user');
    }

    public static function warnaKondisi(string $kondisi): string
    {
        return match ($kondisi) {
            self::KONDISI_BAIK => 'bg-emerald-100 text-emerald-800',
            self::KONDISI_PERLU_PEMELIHARAAN => 'bg-blue-100 text-blue-700',
            self::KONDISI_RUSAK_RINGAN => 'bg-amber-100 text-amber-800',
            self::KONDISI_RUSAK_BERAT => 'bg-red-100 text-red-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}
