<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AspirasiSaran extends Model
{
    use HasFactory;

    public const JENIS_ASPIRASI = 'Aspirasi';
    public const JENIS_SARAN = 'Saran';
    public const JENIS_USULAN_FASILITAS = 'Usulan Fasilitas';
    public const JENIS_LAINNYA = 'Lainnya';

    public const DAFTAR_JENIS = [
        self::JENIS_ASPIRASI,
        self::JENIS_SARAN,
        self::JENIS_USULAN_FASILITAS,
        self::JENIS_LAINNYA,
    ];

    public const STATUS_BARU = 'Baru';
    public const STATUS_DITINJAU = 'Ditinjau';
    public const STATUS_DITINDAKLANJUTI = 'Ditindaklanjuti';
    public const STATUS_SELESAI = 'Selesai';

    public const DAFTAR_STATUS = [
        self::STATUS_BARU,
        self::STATUS_DITINJAU,
        self::STATUS_DITINDAKLANJUTI,
        self::STATUS_SELESAI,
    ];

    protected $table = 'aspirasi_saran';

    protected $primaryKey = 'id_aspirasi';

    protected $fillable = [
        'id_warga',
        'id_wilayah',
        'judul',
        'jenis',
        'isi',
        'status',
        'tanggapan_admin',
        'id_admin_penanggap',
        'ditanggapi_pada',
    ];

    protected $attributes = [
        'jenis' => self::JENIS_ASPIRASI,
        'status' => self::STATUS_BARU,
    ];

    protected function casts(): array
    {
        return [
            'ditanggapi_pada' => 'datetime',
        ];
    }

    public function warga(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_warga', 'id_user');
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'id_wilayah', 'id_wilayah');
    }

    public function adminPenanggap(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin_penanggap', 'id_user');
    }

    public function scopeMilik(Builder $query, User $user): Builder
    {
        return $query->where('id_warga', $user->id_user);
    }

    public static function warnaStatus(string $status): string
    {
        return match ($status) {
            self::STATUS_BARU => 'bg-gray-100 text-gray-700',
            self::STATUS_DITINJAU => 'bg-blue-100 text-blue-700',
            self::STATUS_DITINDAKLANJUTI => 'bg-amber-100 text-amber-800',
            self::STATUS_SELESAI => 'bg-emerald-100 text-emerald-800',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}
