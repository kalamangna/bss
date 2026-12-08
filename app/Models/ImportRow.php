<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportRow extends Model
{
    use HasFactory;

    protected $table = 'import_rows';

    protected $fillable = [
        'import_batch_id',
        'row_number',
        'raw_data',
        'status',
        'error_code',
        'error_field',
        'error_value',
        'error_message',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'raw_data' => 'array',
            'row_number' => 'integer',
            'processed_at' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ImportBatch::class, 'import_batch_id');
    }
}
