<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImportBatch extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'import_batches';

    protected $fillable = [
        'sumber',
        'nama_batch',
        'tanggal_import',
        'total_rows',
        'berhasil',
        'gagal',
        'status',
        'imported_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_import' => 'datetime',
            'total_rows' => 'integer',
            'berhasil' => 'integer',
            'gagal' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function rows(): HasMany
    {
        return $this->hasMany(ImportRow::class);
    }

    public function importer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'imported_by');
    }
}
