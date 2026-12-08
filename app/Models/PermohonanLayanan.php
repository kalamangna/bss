<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermohonanLayanan extends Model
{
    protected $table = 'permohonan_layanan';

    protected $fillable = [
        'nomor_permohonan',
        'kode_pelacakan_hash',
        'jenis_layanan_id',
        'penduduk_id',
        'nama_pemohon',
        'nik_pemohon',
        'nomor_telepon',
        'alamat_pemohon',
        'uraian_permohonan',
        'data_layanan',
        'status',
        'penandatangan_id',
        'catatan_internal',
    ];

    protected function casts(): array
    {
        return [
            'data_layanan' => 'array',
        ];
    }

    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayananPublik::class, 'jenis_layanan_id');
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function penandatangan(): BelongsTo
    {
        return $this->belongsTo(Aparatur::class, 'penandatangan_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPermohonanLayanan::class, 'permohonan_layanan_id');
    }
}
