<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EkonomiKeluarga extends Model
{
    use HasFactory;

    protected $table = 'ekonomi_keluarga';

    protected $fillable = [
        'keluarga_id',
        'penghasilan_keluarga',
        'penghasilan_tetap',
        'anggota_produktif_tidak_bekerja',
        'memiliki_usaha',
        'jenis_usaha',
        'usaha_di_bongki',
        'memiliki_aset',
        'aset_produktif',
    ];

    protected function casts(): array
    {
        return [
            'penghasilan_keluarga' => 'decimal:2',
            'penghasilan_tetap' => 'boolean',
            'anggota_produktif_tidak_bekerja' => 'boolean',
            'memiliki_usaha' => 'boolean',
            'usaha_di_bongki' => 'boolean',
            'memiliki_aset' => 'boolean',
        ];
    }

    public function keluarga(): BelongsTo
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function penghasilanRangeLabel(): ?string
    {
        return match ((int) $this->penghasilan_keluarga) {
            500000 => 'Rp 0 - Rp 500.000',
            1000000 => 'Rp 500.000 - Rp 1.000.000',
            2500000 => 'Rp 1.000.000 - Rp 2.500.000',
            5000000 => 'Rp 2.500.000 - Rp 5.000.000',
            10000000 => 'Rp 5.000.000 - Rp 10.000.000',
            20000000 => 'Rp 10.000.000 - Rp 20.000.000',
            20000001 => 'Di atas Rp 20.000.000',
            default => $this->penghasilan_keluarga !== null
                ? 'Rp '.number_format((float) $this->penghasilan_keluarga, 0, ',', '.')
                : null,
        };
    }
}
