<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporBongki extends Model
{
    public const STATUSES = ['MENUNGGU', 'DIPROSES', 'SELESAI', 'DITOLAK'];

    public const CATEGORIES = [
        'Jalan Rusak',
        'Lampu Jalan Mati',
        'Sampah',
        'Drainase',
        'Fasilitas Umum',
        'Pelayanan',
        'Saran & Masukan',
        'Lainnya',
    ];

    protected $table = 'lapor_bongki';

    protected $fillable = [
        'kode_laporan',
        'kode_pelacakan_hash',
        'nama_pelapor',
        'nik_pelapor',
        'nomor_telepon',
        'alamat_pelapor',
        'kategori',
        'lokasi',
        'uraian',
        'foto_path',
        'status',
        'catatan_internal',
    ];

    protected function casts(): array
    {
        return [
            'kode_laporan' => 'encrypted',
        ];
    }

    public function histories(): HasMany
    {
        return $this->hasMany(LaporBongkiHistory::class, 'lapor_bongki_id');
    }
}
