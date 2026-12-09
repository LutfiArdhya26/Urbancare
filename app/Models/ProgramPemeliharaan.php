<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramPemeliharaan extends Model
{
    use HasFactory;

    public const STATUS_TERJADWAL = 'Terjadwal';
    public const STATUS_BERJALAN = 'Berjalan';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DITUNDA = 'Ditunda';

    public const DAFTAR_STATUS = [
        self::STATUS_TERJADWAL,
        self::STATUS_BERJALAN,
        self::STATUS_SELESAI,
        self::STATUS_DITUNDA,
    ];

    protected $table = 'program_pemeliharaan';

    protected $primaryKey = 'id_program';

    protected $fillable = [
        'nama_program',
        'deskripsi',
        'id_wilayah',
        'id_fasilitas',
        'id_unit',
        'id_admin',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected $attributes = [
        'status' => self::STATUS_TERJADWAL,
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'id_wilayah', 'id_wilayah');
    }

    public function fasilitas(): BelongsTo
    {
        return $this->belongsTo(FasilitasKota::class, 'id_fasilitas', 'id_fasilitas');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitPenanganan::class, 'id_unit', 'id_unit');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_user');
    }

    public static function warnaStatus(string $status): string
    {
        return match ($status) {
            self::STATUS_TERJADWAL => 'bg-blue-100 text-blue-700',
            self::STATUS_BERJALAN => 'bg-amber-100 text-amber-800',
            self::STATUS_SELESAI => 'bg-emerald-100 text-emerald-800',
            self::STATUS_DITUNDA => 'bg-red-100 text-red-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}
