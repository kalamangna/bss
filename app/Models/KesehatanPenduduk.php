<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KesehatanPenduduk extends Model
{
    use HasFactory;

    protected $table = 'kesehatan_penduduk';

    protected $fillable = [
        'penduduk_id',
        'status_kesehatan',
        'kategori_khusus',
        'indikasi_stunting',
        'status_kehamilan',
        'usia_kehamilan',
        'pemeriksaan_kehamilan',
        'tempat_pemeriksaan',
        'kebutuhan_pendampingan',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'indikasi_stunting' => 'boolean',
            'usia_kehamilan' => 'integer',
        ];
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class);
    }
}
