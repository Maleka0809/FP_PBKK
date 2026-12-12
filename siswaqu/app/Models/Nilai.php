<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilai';

    protected $fillable = [
        'siswa_id',
        'mapel_id',
        'nilai',
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'float',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    public function getNilaiFormattedAttribute(): string
    {
        $val = (float) $this->nilai;

        if (floor($val) == $val) {
            return (string) (int) $val;
        }

        return rtrim(rtrim(number_format($val, 2, '.', ''), '0'), '.');
    }

    public function getPredikatAttribute(): string
    {
        $val = (float) $this->nilai;

        return match (true) {
            $val >= 85 => 'A',
            $val >= 75 => 'B',
            $val >= 65 => 'C',
            $val >= 55 => 'D',
            default => 'E',
        };
    }

    public function getPredikatBadgeClassAttribute(): string
    {
        return match ($this->predikat) {
            'A' => 'bg-success',
            'B' => 'bg-primary',
            'C' => 'bg-info text-dark',
            'D' => 'bg-warning text-dark',
            default => 'bg-danger',
        };
    }
}
