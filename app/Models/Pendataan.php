<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendataan extends Model
{
    use HasFactory;

    protected $table = 'pendataan';

    protected $fillable = [
        'keluarga_id',
        'petugas_id',
        'tanggal_pendataan',
        'sumber_data',
        'timestamp_form',
        'status_verifikasi',
        'catatan_verifikasi',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pendataan' => 'date',
            'timestamp_form' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function keluarga(): BelongsTo
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
