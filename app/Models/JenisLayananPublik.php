<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisLayananPublik extends Model
{
    protected $table = 'jenis_layanan_publik';

    protected $fillable = [
        'kode',
        'slug',
        'nama_layanan',
        'deskripsi',
        'persyaratan',
        'urutan',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }

    public function permohonan(): HasMany
    {
        return $this->hasMany(PermohonanLayanan::class, 'jenis_layanan_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
