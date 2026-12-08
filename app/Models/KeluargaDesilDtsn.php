<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeluargaDesilDtsn extends Model
{
    use HasFactory;

    protected $table = 'keluarga_desil_dtsn';

    protected $fillable = [
        'keluarga_id',
        'master_desil_dtsn_id',
        'tahun',
        'triwulan',
        'sumber_data',
        'tanggal_ditetapkan',
        'catatan',
        'ditetapkan_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_ditetapkan' => 'date',
            'tahun' => 'integer',
            'triwulan' => 'integer',
        ];
    }

    public function keluarga(): BelongsTo
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function desil(): BelongsTo
    {
        return $this->belongsTo(DesilDtsn::class, 'master_desil_dtsn_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditetapkan_oleh');
    }

    public function labelPeriode(): string
    {
        return 'TW.'.['', 'I', 'II', 'III', 'IV'][$this->triwulan].' '.$this->tahun;
    }
}