<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporBongkiHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'lapor_bongki_id',
        'user_id',
        'status_sebelumnya',
        'status',
        'catatan_publik',
        'created_at',
    ];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(LaporBongki::class, 'lapor_bongki_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
