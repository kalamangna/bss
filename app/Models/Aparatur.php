<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aparatur extends Model
{
    use HasFactory;

    protected $table = 'aparatur';

    protected $fillable = [
        'nama_lengkap',
        'nip',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'pendidikan_terakhir',
        'pangkat_golongan',
        'nomor_sk_pengangkatan',
        'nomor_sk_pemberhentian',
        'jabatan_id',
        'foto_path',
        'urutan',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'jabatan_id' => 'integer',
            'tanggal_lahir' => 'date',
            'urutan' => 'integer',
            'status_aktif' => 'boolean',
        ];
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }
}
