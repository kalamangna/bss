<?php

namespace App\Providers;

use App\Models\Dokumen;
use App\Models\ArsipDokumen;
use App\Models\Aparatur;
use App\Models\Berita;
use App\Models\EkonomiKeluarga;
use App\Models\Galeri;
use App\Models\ImportBatch;
use App\Models\ImportRow;
use App\Models\JenisBantuan;
use App\Models\Jabatan;
use App\Models\Keluarga;
use App\Models\KeluargaRumah;
use App\Models\KesehatanKeluarga;
use App\Models\KesehatanPenduduk;
use App\Models\PenerimaBantuan;
use App\Models\Pendataan;
use App\Models\Penduduk;
use App\Models\Pengumuman;
use App\Models\Rumah;
use App\Models\Wilayah;
use App\Observers\AuditObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([
            Aparatur::class,
            ArsipDokumen::class,
            Berita::class,
            Dokumen::class,
            EkonomiKeluarga::class,
            Galeri::class,
            ImportBatch::class,
            ImportRow::class,
            Jabatan::class,
            JenisBantuan::class,
            Keluarga::class,
            KeluargaRumah::class,
            KesehatanKeluarga::class,
            KesehatanPenduduk::class,
            PenerimaBantuan::class,
            Pendataan::class,
            Penduduk::class,
            Pengumuman::class,
            Rumah::class,
            Wilayah::class,
        ] as $model) {
            $model::observe(AuditObserver::class);
        }
    }
}
