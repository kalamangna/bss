<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DesilDtsn extends Model
{
    use HasFactory;

    protected $table = 'master_desil_dtsn';

    protected $fillable = ['nilai', 'nama', 'keterangan', 'status_aktif'];

    protected function casts(): array
    {
        return ['status_aktif' => 'boolean'];
    }

    public function keluargaDesil(): HasMany
    {
        return $this->hasMany(KeluargaDesilDtsn::class, 'master_desil_dtsn_id');
    }
}