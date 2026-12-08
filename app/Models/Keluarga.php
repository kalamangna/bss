<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Keluarga extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::created(function (self $keluarga): void {
            $keluarga->syncKepalaKeluargaPenduduk();
        });

        static::updated(function (self $keluarga): void {
            if ($keluarga->wasChanged(['nik_kepala_keluarga', 'nama_kepala_keluarga', 'tanggal_lahir_kepala', 'jenis_kelamin_kepala', 'agama_kepala', 'status_perkawinan_kepala', 'pekerjaan_kepala', 'status_pekerjaan_kepala'])) {
                $keluarga->syncKepalaKeluargaPenduduk();
            }
        });
    }

    protected $table = 'keluarga';

    protected $fillable = [
        'no_kk',
        'nik_kepala_keluarga',
        'nama_kepala_keluarga',
        'tanggal_lahir_kepala',
        'jenis_kelamin_kepala',
        'agama_kepala',
        'status_perkawinan_kepala',
        'pekerjaan_kepala',
        'status_pekerjaan_kepala',
        'penghasilan_kepala',
        'alamat_lengkap',
        'wilayah_id',
        'source_import_row_id',
        'jumlah_anggota',
        'status_aktif',
        'status_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir_kepala' => 'date',
            'penghasilan_kepala' => 'decimal:2',
            'status_aktif' => 'boolean',
        ];
    }

    /**
     * Get the region assigned to this family.
     */
    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class);
    }

    /**
     * Get the residents in this family.
     */
    public function penduduk(): HasMany
    {
        return $this->hasMany(Penduduk::class);
    }

    public function sourceImportRow(): BelongsTo
    {
        return $this->belongsTo(ImportRow::class, 'source_import_row_id');
    }

    public function rumah(): BelongsToMany
    {
        return $this->belongsToMany(Rumah::class, 'keluarga_rumah');
    }

    public function ekonomiKeluarga(): HasOne
    {
        return $this->hasOne(EkonomiKeluarga::class);
    }

    public function penerimaBantuan(): HasMany
    {
        return $this->hasMany(PenerimaBantuan::class);
    }

    public function kesehatanKeluarga(): HasOne
    {
        return $this->hasOne(KesehatanKeluarga::class);
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }

    public function pendataan(): HasMany
    {
        return $this->hasMany(Pendataan::class);
    }

    public function desilDtsn(): HasMany
    {
        return $this->hasMany(KeluargaDesilDtsn::class)->orderByDesc('tahun')->orderByDesc('triwulan');
    }

    public function syncKepalaKeluargaPenduduk(array $personData = []): void
    {
        if (blank($this->nik_kepala_keluarga) || blank($this->nama_kepala_keluarga)) {
            return;
        }

        $head = $this->penduduk()
            ->where('hubungan_keluarga', 'Kepala Keluarga')
            ->first();

        $payload = [
            'keluarga_id' => $this->id,
            'nik' => $this->nik_kepala_keluarga,
            'nama_lengkap' => $this->nama_kepala_keluarga,
            'kewarganegaraan' => $personData['kewarganegaraan'] ?? null,
            'nama_ayah' => $personData['nama_ayah'] ?? null,
            'nama_ibu' => $personData['nama_ibu'] ?? null,
            'hubungan_keluarga' => 'Kepala Keluarga',
            'jenis_kelamin' => $this->jenis_kelamin_kepala,
            'tempat_lahir' => null,
            'tanggal_lahir' => $this->tanggal_lahir_kepala,
            'agama' => $this->agama_kepala,
            'status_perkawinan' => $this->status_perkawinan_kepala,
            'pekerjaan_utama' => $this->pekerjaan_kepala,
            'status_pekerjaan' => $this->status_pekerjaan_kepala,
            'status_aktif' => $this->status_aktif,
        ];
        $payload = array_merge($payload, array_filter([
            'tempat_lahir' => $personData['tempat_lahir'] ?? null,
            'pendidikan_terakhir' => $personData['pendidikan_terakhir'] ?? null,
            'status_pendidikan' => $personData['status_pendidikan'] ?? null,
            'disabilitas' => $personData['disabilitas'] ?? null,
            'jenis_disabilitas' => $personData['jenis_disabilitas'] ?? null,
            'memiliki_bpjs' => $personData['memiliki_bpjs'] ?? null,
            'tinggal_bersama' => $personData['tinggal_bersama'] ?? null,
        ], fn ($value) => $value !== null));

        if ($head) {
            $head->fill($payload)->save();
            return;
        }

        $this->penduduk()->create($payload);
    }

    public function syncJumlahAnggota(): void
    {
        $this->forceFill([
            'jumlah_anggota' => $this->penduduk()
                ->where('status_aktif', true)
                ->where('hubungan_keluarga', '!=', 'Kepala Keluarga')
                ->count(),
        ])->saveQuietly();
    }

    public function bayiBalitaCount(): int
    {
        return $this->penduduk()
            ->whereNotNull('tanggal_lahir')
            ->get()
            ->filter(function ($penduduk) {
                if (! $penduduk->tanggal_lahir) {
                    return false;
                }

                $ageInMonths = $penduduk->tanggal_lahir->diffInMonths(now());

                return $ageInMonths <= 60;
            })
            ->count();
    }

    public function lansiaCount(): int
    {
        return $this->penduduk()
            ->whereNotNull('tanggal_lahir')
            ->get()
            ->filter(function ($penduduk) {
                if (! $penduduk->tanggal_lahir) {
                    return false;
                }

                $ageInYears = $penduduk->tanggal_lahir->age;

                return $ageInYears >= 60;
            })
            ->count();
    }
}
