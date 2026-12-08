<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penduduk extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(function (self $penduduk): void {
            $penduduk->keluarga?->syncJumlahAnggota();
        });

        static::deleted(function (self $penduduk): void {
            $penduduk->keluarga?->syncJumlahAnggota();
        });
    }

    protected $table = 'penduduk';

    protected $fillable = [
        'keluarga_id',
        'source_import_row_id',
        'nik',
        'nama_lengkap',
        'kewarganegaraan',
        'nama_ayah',
        'nama_ibu',
        'hubungan_keluarga',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'status_perkawinan',
        'pendidikan_terakhir',
        'status_pendidikan',
        'pekerjaan_utama',
        'status_pekerjaan',
        'disabilitas',
        'jenis_disabilitas',
        'memiliki_bpjs',
        'tinggal_bersama',
        'status_aktif',
        'status_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'disabilitas' => 'boolean',
            'memiliki_bpjs' => 'boolean',
            'tinggal_bersama' => 'boolean',
            'status_aktif' => 'boolean',
        ];
    }

    /**
     * Get the family this resident belongs to.
     */
    public function keluarga(): BelongsTo
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function sourceImportRow(): BelongsTo
    {
        return $this->belongsTo(ImportRow::class, 'source_import_row_id');
    }

    public function kesehatan(): HasMany
    {
        return $this->hasMany(KesehatanPenduduk::class);
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }

    public function permohonanLayanan(): HasMany
    {
        return $this->hasMany(PermohonanLayanan::class);
    }

    public function usiaDalamBulan(): ?int
    {
        if (! $this->tanggal_lahir || $this->tanggal_lahir->isFuture()) {
            return null;
        }

        return $this->tanggal_lahir->diffInMonths(now());
    }

    public function usiaLabel(): ?string
    {
        $months = $this->usiaDalamBulan();

        if ($months === null) {
            return null;
        }

        if ($months < 12) {
            return $months.' bulan';
        }

        $years = intdiv($months, 12);
        $remainingMonths = $months % 12;

        return $years.' tahun'.($remainingMonths > 0 ? ' '.$remainingMonths.' bulan' : '');
    }

    public function kategoriUsia(): ?string
    {
        $months = $this->usiaDalamBulan();

        return match (true) {
            $months === null => null,
            $months < 12 => 'Bayi',
            $months < 72 => 'Balita',
            $months < 156 => 'Anak',
            $months < 216 => 'Remaja',
            $months < 720 => 'Dewasa',
            default => 'Lansia',
        };
    }
}
