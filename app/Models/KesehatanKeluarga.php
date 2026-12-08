<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KesehatanKeluarga extends Model
{
    use HasFactory;

    protected $table = 'kesehatan_keluarga';

    protected $fillable = [
        'keluarga_id',
        'ada_bayi_balita',
        'terdata_posyandu',
        'rutin_posyandu',
        'ada_ibu_hamil',
        'butuh_pendampingan',
        'ada_lansia',
        'kondisi_lansia',
    ];

    protected function casts(): array
    {
        return [
            'ada_bayi_balita' => 'boolean',
            'terdata_posyandu' => 'boolean',
            'rutin_posyandu' => 'boolean',
            'ada_ibu_hamil' => 'boolean',
            'butuh_pendampingan' => 'boolean',
            'ada_lansia' => 'boolean',
        ];
    }

    public function keluarga(): BelongsTo
    {
        return $this->belongsTo(Keluarga::class);
    }
}
