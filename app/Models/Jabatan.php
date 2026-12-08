<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'parent_id',
        'urutan',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'parent_id' => 'integer',
            'urutan' => 'integer',
            'status_aktif' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->orderBy('urutan')
            ->orderBy('nama');
    }

    public function childrenRecursive(): HasMany
    {
        return $this->children()
            ->where('status_aktif', true)
            ->with(['aparaturAktif', 'childrenRecursive']);
    }

    public function aparatur(): HasMany
    {
        return $this->hasMany(Aparatur::class);
    }

    public function aparaturAktif(): HasMany
    {
        return $this->aparatur()
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->orderBy('nama_lengkap');
    }
}
