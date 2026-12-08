<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rumah extends Model
{
    use HasFactory;

    protected $table = 'rumah';

    protected $fillable = [
        'status_kepemilikan',
        'kondisi_umum',
        'jenis_lantai',
        'jenis_dinding',
        'jenis_atap',
        'sumber_air',
        'sumber_penerangan',
        'daya_listrik',
        'foto_tampak_depan',
        'foto_tampak_samping',
        'foto_tampak_dalam',
        'memiliki_toilet',
        'memiliki_septic_tank',
        'rawan_banjir',
        'membutuhkan_perbaikan',
        'bagian_perbaikan',
        'latitude',
        'longitude',
        'lokasi_maps',
    ];

    protected function casts(): array
    {
        return [
            'memiliki_toilet' => 'boolean',
            'memiliki_septic_tank' => 'boolean',
            'rawan_banjir' => 'boolean',
            'membutuhkan_perbaikan' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function keluarga(): BelongsToMany
    {
        return $this->belongsToMany(Keluarga::class, 'keluarga_rumah');
    }

    public function keluargaRumah(): HasMany
    {
        return $this->hasMany(KeluargaRumah::class);
    }
}
