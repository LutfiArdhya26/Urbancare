<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusLaporan extends Model
{
    use HasFactory;

    public const MENUNGGU_VERIFIKASI = 1;
    public const DIVERIFIKASI = 2;
    public const DITUGASKAN = 3;
    public const DIPROSES = 4;
    public const SELESAI = 5;
    public const DITOLAK = 6;

    protected $table = 'status_laporan';

    protected $primaryKey = 'id_status';

    public $timestamps = false;

    protected $fillable = ['nama_status'];

    /**
     * Kelas Tailwind untuk badge status.
     */
    public static function warna(int $id): string
    {
        return match ($id) {
            self::MENUNGGU_VERIFIKASI => 'bg-gray-100 text-gray-700',
            self::DIVERIFIKASI => 'bg-blue-100 text-blue-700',
            self::DITUGASKAN => 'bg-purple-100 text-purple-700',
            self::DIPROSES => 'bg-yellow-100 text-yellow-700',
            self::SELESAI => 'bg-green-100 text-green-700',
            self::DITOLAK => 'bg-red-100 text-red-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}
