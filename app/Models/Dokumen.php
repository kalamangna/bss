<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokumen extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'dokumen';

    protected $fillable = [
        'keluarga_id',
        'penduduk_id',
        'jenis_dokumen',
        'nama_file',
        'path_file',
        'url_file',
        'mime_type',
        'ukuran_file',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'ukuran_file' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function keluarga(): BelongsTo
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
