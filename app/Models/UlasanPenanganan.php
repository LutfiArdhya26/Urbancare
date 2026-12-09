<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UlasanPenanganan extends Model
{
    use HasFactory;

    protected $table = 'ulasan_penanganan';

    protected $primaryKey = 'id_ulasan';

    protected $fillable = [
        'id_laporan',
        'id_warga',
        'rating',
        'komentar',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'id_laporan', 'id_laporan');
    }

    public function warga(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_warga', 'id_user');
    }

    public static function labelRating(int $rating): string
    {
        return match ($rating) {
            1 => 'Sangat Buruk',
            2 => 'Buruk',
            3 => 'Cukup',
            4 => 'Baik',
            5 => 'Sangat Baik',
            default => '-',
        };
    }
}
