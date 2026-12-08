<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipDokumen extends Model
{
    use HasFactory;

    protected $table = 'arsip_dokumen';

    protected $fillable = [
        'judul',
        'jenis',
        'nomor',
        'tahun',
        'nama_file',
        'path_file',
        'mime_type',
        'ukuran_file',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'ukuran_file' => 'integer',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function canPreview(): bool
    {
        return in_array($this->mime_type, ['application/pdf', 'image/jpeg', 'image/png'], true);
    }
}
