<?php

use App\Http\Controllers\AparaturController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\EkonomiKeluargaController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\JenisBantuanController;
use App\Http\Controllers\KeluargaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KesehatanKeluargaController;
use App\Http\Controllers\KesehatanPendudukController;
use App\Http\Controllers\LaporBongkiAdminController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\PenerimaBantuanController;
use App\Http\Controllers\PermohonanLayananAdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\PublicLaporBongkiController;
use App\Http\Controllers\PublicLayananController;
use App\Http\Controllers\PublicGaleriController;
use App\Http\Controllers\PublicBeritaController;
use App\Http\Controllers\PublicPengumumanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RumahController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicHomeController::class)->name('public.home');
Route::get('/pelayanan', [PublicLayananController::class, 'landing'])->name('public.layanan.landing');
Route::get('/galeri', [PublicGaleriController::class, 'index'])->name('public.galeri');
Route::get('/berita', [PublicBeritaController::class, 'index'])->name('public.berita.index');
Route::get('/berita/{berita:slug}', [PublicBeritaController::class, 'show'])->name('public.berita.show');
Route::get('/pengumuman/{pengumuman:slug}', [PublicPengumumanController::class, 'show'])->name('public.pengumuman.show');
Route::view('/survei-kepuasan-masyarakat', 'public.skm')->name('public.skm');
Route::get('/peta-referensi-kelurahan/{map}', [WilayahController::class, 'referenceKelurahanMap'])
    ->name('public.reference-village-map');

Route::redirect('/profil', '/#profil')->name('public.profile');

Route::get('/lapor-bongki', [PublicLaporBongkiController::class, 'index'])
    ->name('public.lapor-bongki.index');
Route::post('/lapor-bongki', [PublicLaporBongkiController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('public.lapor-bongki.store');
Route::get('/lapor-bongki/terkirim', [PublicLaporBongkiController::class, 'submitted'])
    ->name('public.lapor-bongki.submitted');
Route::get('/lapor-bongki/cek-status', [PublicLaporBongkiController::class, 'status'])
    ->name('public.lapor-bongki.status');
Route::post('/lapor-bongki/cek-status', [PublicLaporBongkiController::class, 'checkStatus'])
    ->middleware('throttle:10,1')
    ->name('public.lapor-bongki.status.check');

Route::get('/layanan/{layanan}/ajukan', [PublicLayananController::class, 'create'])
    ->name('public.layanan.apply');
Route::post('/layanan/{layanan}/cek-nik', [PublicLayananController::class, 'lookupNik'])
    ->middleware('throttle:5,1')
    ->name('public.layanan.lookup-nik');
Route::post('/layanan/{layanan}/ajukan', [PublicLayananController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('public.layanan.store');
Route::get('/layanan/permohonan/berhasil', [PublicLayananController::class, 'submitted'])
    ->name('public.layanan.submitted');
Route::get('/layanan/cek-status', [PublicLayananController::class, 'status'])
    ->name('public.layanan.status');
Route::post('/layanan/cek-status', [PublicLayananController::class, 'checkStatus'])
    ->middleware('throttle:10,1')
    ->name('public.layanan.status.check');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->middleware(['role:SUPER ADMIN,ADMIN,PETUGAS,PIMPINAN', 'permission:dashboard.view'])->name('dashboard');
    Route::get('/profil-akun', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil-akun', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil-akun/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::middleware(['role:SUPER ADMIN,ADMIN,PETUGAS', 'permission:domain.manage'])->group(function () {
    });
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::middleware(['role:SUPER ADMIN,ADMIN', 'permission:gallery.manage'])->prefix('/admin/galeri')->name('admin.galeri.')->group(function () {
        Route::get('/', [GaleriController::class, 'index'])->name('index');
        Route::get('/create', [GaleriController::class, 'create'])->name('create');
        Route::post('/', [GaleriController::class, 'store'])->name('store');
        Route::get('/{galeri}/edit', [GaleriController::class, 'edit'])->name('edit');
        Route::get('/{galeri}', [GaleriController::class, 'show'])->name('show');
        Route::put('/{galeri}', [GaleriController::class, 'update'])->name('update');
        Route::delete('/{galeri}', [GaleriController::class, 'destroy'])->name('destroy');
    });
    Route::middleware(['role:SUPER ADMIN,ADMIN', 'permission:news.manage'])->prefix('/admin/berita')->name('admin.berita.')->group(function () {
        Route::get('/', [BeritaController::class, 'index'])->name('index');
        Route::get('/create', [BeritaController::class, 'create'])->name('create');
        Route::post('/', [BeritaController::class, 'store'])->name('store');
        Route::get('/{berita}/edit', [BeritaController::class, 'edit'])->name('edit');
        Route::get('/{berita}', [BeritaController::class, 'show'])->name('show');
        Route::put('/{berita}', [BeritaController::class, 'update'])->name('update');
        Route::delete('/{berita}', [BeritaController::class, 'destroy'])->name('destroy');
    });
    Route::middleware(['role:SUPER ADMIN,ADMIN', 'permission:announcements.manage'])->prefix('/admin/pengumuman')->name('admin.pengumuman.')->group(function () {
        Route::get('/', [PengumumanController::class, 'index'])->name('index');
        Route::get('/create', [PengumumanController::class, 'create'])->name('create');
        Route::post('/', [PengumumanController::class, 'store'])->name('store');
        Route::get('/{pengumuman}/edit', [PengumumanController::class, 'edit'])->name('edit');
        Route::get('/{pengumuman}', [PengumumanController::class, 'show'])->name('show');
        Route::put('/{pengumuman}', [PengumumanController::class, 'update'])->name('update');
        Route::delete('/{pengumuman}', [PengumumanController::class, 'destroy'])->name('destroy');
    });
    Route::middleware(['role:SUPER ADMIN,ADMIN,PETUGAS,PIMPINAN', 'permission:complaints.view'])->group(function () {
        Route::get('/lapor-bongki-admin', [LaporBongkiAdminController::class, 'index'])->name('lapor-bongki-admin.index');
        Route::get('/lapor-bongki-admin/{laporBongki}', [LaporBongkiAdminController::class, 'show'])->name('lapor-bongki-admin.show');
        Route::get('/lapor-bongki-admin/{laporBongki}/foto/preview', [LaporBongkiAdminController::class, 'previewPhoto'])->name('lapor-bongki-admin.photo.preview');
        Route::get('/lapor-bongki-admin/{laporBongki}/foto', [LaporBongkiAdminController::class, 'downloadPhoto'])->name('lapor-bongki-admin.photo');
    });
    Route::post('/lapor-bongki-admin/{laporBongki}', [LaporBongkiAdminController::class, 'update'])
        ->middleware(['role:SUPER ADMIN,ADMIN,PETUGAS', 'permission:complaints.manage'])
        ->name('lapor-bongki-admin.update');
    Route::middleware(['role:SUPER ADMIN,ADMIN,PETUGAS,PIMPINAN', 'permission:service-applications.view'])->group(function () {
        Route::get('/persuratan', [PermohonanLayananAdminController::class, 'index'])->name('permohonan-layanan.index');
        Route::get('/persuratan/{permohonanLayanan}', [PermohonanLayananAdminController::class, 'show'])->name('permohonan-layanan.show');
        Route::get('/persuratan/{permohonanLayanan}/surat', [PermohonanLayananAdminController::class, 'printLetter'])->name('permohonan-layanan.print');
        Route::post('/persuratan/{permohonanLayanan}/catatan', [PermohonanLayananAdminController::class, 'saveNote'])
            ->middleware(['role:SUPER ADMIN,ADMIN,PETUGAS', 'permission:service-applications.manage'])
            ->name('permohonan-layanan.note');
        Route::post('/persuratan/{permohonanLayanan}/penandatangan', [PermohonanLayananAdminController::class, 'assignSigner'])
            ->middleware(['role:SUPER ADMIN,ADMIN,PETUGAS', 'permission:service-applications.manage'])
            ->name('permohonan-layanan.signer');
        Route::get('/persuratan/{permohonanLayanan}/dokumen/{dokumen}', [PermohonanLayananAdminController::class, 'document'])->name('permohonan-layanan.document');
    });
    Route::middleware(['role:SUPER ADMIN,ADMIN', 'permission:service-applications.edit'])->group(function () {
        Route::get('/persuratan/{permohonanLayanan}/edit', [PermohonanLayananAdminController::class, 'edit'])->name('permohonan-layanan.edit');
        Route::put('/persuratan/{permohonanLayanan}', [PermohonanLayananAdminController::class, 'update'])->name('permohonan-layanan.update');
    });
    Route::delete('/persuratan/{permohonanLayanan}', [PermohonanLayananAdminController::class, 'destroy'])
        ->middleware(['role:SUPER ADMIN,ADMIN', 'permission:service-applications.delete'])
        ->name('permohonan-layanan.destroy');
    Route::post('/persuratan/{permohonanLayanan}/status', [PermohonanLayananAdminController::class, 'updateStatus'])
        ->middleware(['role:SUPER ADMIN,ADMIN,PETUGAS', 'permission:service-applications.manage'])
        ->name('permohonan-layanan.status');
    Route::middleware('role:SUPER ADMIN,ADMIN,PETUGAS,PIMPINAN')->group(function () {
        Route::get('/wilayah', [WilayahController::class, 'index'])->name('wilayah.index');
        Route::get('/wilayah/{wilayah}', [WilayahController::class, 'show'])->name('wilayah.show');
        Route::get('/jabatan', [JabatanController::class, 'index'])->middleware('role:SUPER ADMIN,ADMIN,PIMPINAN')->name('jabatan.index');
        Route::get('/jabatan/{jabatan}', [JabatanController::class, 'show'])->whereNumber('jabatan')->middleware('role:SUPER ADMIN,ADMIN,PIMPINAN')->name('jabatan.show');
        Route::get('/aparatur', [AparaturController::class, 'index'])->middleware('role:SUPER ADMIN,ADMIN,PIMPINAN')->name('aparatur.index');
        Route::get('/aparatur/{aparatur}', [AparaturController::class, 'show'])->whereNumber('aparatur')->middleware('role:SUPER ADMIN,ADMIN,PIMPINAN')->name('aparatur.show');
        Route::get('/keluarga', [KeluargaController::class, 'index'])->name('keluarga.index');
        Route::get('/desil-dtsn', [KeluargaController::class, 'desilIndex'])->name('desil-dtsn.index');
        Route::get('/desil-dtsn/keluarga/{keluarga}', [KeluargaController::class, 'desilShow'])->name('desil-dtsn.show');
        Route::get('/keluarga/create', [KeluargaController::class, 'create'])->name('keluarga.create');
        Route::get('/keluarga/{keluarga}/edit', [KeluargaController::class, 'edit'])->name('keluarga.edit');
        Route::get('/keluarga/{keluarga}', [KeluargaController::class, 'show'])->name('keluarga.show');
        Route::get('/penduduk', [PendudukController::class, 'index'])->name('penduduk.index');
        Route::get('/peta-penduduk', [PendudukController::class, 'map'])->name('penduduk.map');
        Route::get('/peta-penduduk/{penduduk}/profil', [PendudukController::class, 'mapProfile'])->name('penduduk.map-profile');
        Route::get('/penduduk/create', [PendudukController::class, 'create'])->name('penduduk.create');
        Route::get('/penduduk/{penduduk}/edit', [PendudukController::class, 'edit'])->name('penduduk.edit');
        Route::get('/penduduk/{penduduk}', [PendudukController::class, 'show'])->name('penduduk.show');
        Route::get('/rumah', [RumahController::class, 'index'])->name('rumah.index');
        Route::get('/rumah/{rumah}/edit', [RumahController::class, 'edit'])->name('rumah.edit');
        Route::get('/rumah/{rumah}', [RumahController::class, 'show'])->name('rumah.show');
        Route::get('/ekonomi-keluarga', [EkonomiKeluargaController::class, 'index'])->name('ekonomi-keluarga.index');
        Route::get('/ekonomi-keluarga/{ekonomiKeluarga}/edit', [EkonomiKeluargaController::class, 'edit'])->name('ekonomi-keluarga.edit');
        Route::get('/ekonomi-keluarga/{ekonomiKeluarga}', [EkonomiKeluargaController::class, 'show'])->name('ekonomi-keluarga.show');
        Route::get('/jenis-bantuan', [JenisBantuanController::class, 'index'])->name('jenis-bantuan.index');
        Route::get('/jenis-bantuan/{jenisBantuan}/edit', [JenisBantuanController::class, 'edit'])->name('jenis-bantuan.edit');
        Route::get('/penerima-bantuan', [PenerimaBantuanController::class, 'index'])->name('penerima-bantuan.index');
        Route::get('/penerima-bantuan/{penerimaBantuan}/edit', [PenerimaBantuanController::class, 'edit'])->name('penerima-bantuan.edit');
        Route::get('/kesehatan-keluarga', [KesehatanKeluargaController::class, 'index'])->name('kesehatan-keluarga.index');
        Route::get('/kesehatan-keluarga/{kesehatanKeluarga}/edit', [KesehatanKeluargaController::class, 'edit'])->name('kesehatan-keluarga.edit');
        Route::get('/kesehatan-keluarga/{kesehatanKeluarga}', [KesehatanKeluargaController::class, 'show'])->name('kesehatan-keluarga.show');
        Route::get('/kesehatan-penduduk', [KesehatanPendudukController::class, 'index'])->name('kesehatan-penduduk.index');
        Route::get('/kesehatan-penduduk/cari-penduduk', [KesehatanPendudukController::class, 'searchResidents'])
            ->middleware(['role:SUPER ADMIN,ADMIN,PETUGAS', 'permission:domain.manage'])
            ->name('kesehatan-penduduk.residents.search');
        Route::get('/kesehatan-penduduk/{kesehatanPenduduk}', [KesehatanPendudukController::class, 'show'])->name('kesehatan-penduduk.show');
        Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
        Route::get('/dokumen/{arsipDokumen}/pratinjau', [DokumenController::class, 'preview'])->name('dokumen.preview');
        Route::get('/dokumen/{arsipDokumen}/unduh', [DokumenController::class, 'download'])->name('dokumen.download');
        Route::get('/audit', [AuditLogController::class, 'index'])->middleware('permission:audit.view')->name('audit.index');
    });

    Route::middleware(['role:SUPER ADMIN,ADMIN,PETUGAS', 'permission:domain.manage'])->group(function () {
        Route::get('/jabatan/create', [JabatanController::class, 'create'])->middleware('role:SUPER ADMIN,ADMIN')->name('jabatan.create');
        Route::get('/jabatan/{jabatan}/edit', [JabatanController::class, 'edit'])->middleware('role:SUPER ADMIN,ADMIN')->name('jabatan.edit');
        Route::post('/jabatan', [JabatanController::class, 'store'])->middleware('role:SUPER ADMIN,ADMIN')->name('jabatan.store');
        Route::put('/jabatan/{jabatan}', [JabatanController::class, 'update'])->middleware('role:SUPER ADMIN,ADMIN')->name('jabatan.update');
        Route::delete('/jabatan/{jabatan}', [JabatanController::class, 'destroy'])->middleware('role:SUPER ADMIN,ADMIN')->name('jabatan.destroy');
        Route::get('/aparatur/create', [AparaturController::class, 'create'])->middleware('role:SUPER ADMIN,ADMIN')->name('aparatur.create');
        Route::get('/aparatur/{aparatur}/edit', [AparaturController::class, 'edit'])->middleware('role:SUPER ADMIN,ADMIN')->name('aparatur.edit');
        Route::post('/aparatur', [AparaturController::class, 'store'])->middleware('role:SUPER ADMIN,ADMIN')->name('aparatur.store');
        Route::put('/aparatur/{aparatur}', [AparaturController::class, 'update'])->middleware('role:SUPER ADMIN,ADMIN')->name('aparatur.update');
        Route::delete('/aparatur/{aparatur}', [AparaturController::class, 'destroy'])->middleware('role:SUPER ADMIN,ADMIN')->name('aparatur.destroy');
        Route::post('/wilayah', [WilayahController::class, 'store'])->name('wilayah.store');
        Route::put('/wilayah/{wilayah}', [WilayahController::class, 'update'])->name('wilayah.update');
        Route::delete('/wilayah/{wilayah}', [WilayahController::class, 'destroy'])->name('wilayah.destroy');
        Route::post('/keluarga', [KeluargaController::class, 'store'])->name('keluarga.store');
        Route::put('/keluarga/{keluarga}', [KeluargaController::class, 'update'])->name('keluarga.update');
        Route::post('/keluarga/{keluarga}/desil-dtsn', [KeluargaController::class, 'storeDesil'])->name('keluarga.desil-dtsn.store');
        Route::delete('/keluarga/{keluarga}', [KeluargaController::class, 'destroy'])->name('keluarga.destroy');
        Route::post('/penduduk', [PendudukController::class, 'store'])->name('penduduk.store');
        Route::put('/penduduk/{penduduk}', [PendudukController::class, 'update'])->name('penduduk.update');
        Route::delete('/penduduk/{penduduk}', [PendudukController::class, 'destroy'])->name('penduduk.destroy');
        Route::post('/rumah', [RumahController::class, 'store'])->name('rumah.store');
        Route::put('/rumah/{rumah}', [RumahController::class, 'update'])->name('rumah.update');
        Route::delete('/rumah/{rumah}', [RumahController::class, 'destroy'])->name('rumah.destroy');
        Route::post('/ekonomi-keluarga', [EkonomiKeluargaController::class, 'store'])->name('ekonomi-keluarga.store');
        Route::put('/ekonomi-keluarga/{ekonomiKeluarga}', [EkonomiKeluargaController::class, 'update'])->name('ekonomi-keluarga.update');
        Route::put('/kesehatan-keluarga/{kesehatanKeluarga}', [KesehatanKeluargaController::class, 'update'])->name('kesehatan-keluarga.update');
        Route::post('/jenis-bantuan', [JenisBantuanController::class, 'store'])->name('jenis-bantuan.store');
        Route::put('/jenis-bantuan/{jenisBantuan}', [JenisBantuanController::class, 'update'])->name('jenis-bantuan.update');
        Route::patch('/jenis-bantuan/{jenisBantuan}/toggle-status', [JenisBantuanController::class, 'toggleStatus'])->name('jenis-bantuan.toggle-status');
        Route::post('/penerima-bantuan', [PenerimaBantuanController::class, 'store'])->name('penerima-bantuan.store');
        Route::put('/penerima-bantuan/{penerimaBantuan}', [PenerimaBantuanController::class, 'update'])->name('penerima-bantuan.update');
        Route::delete('/penerima-bantuan/{penerimaBantuan}', [PenerimaBantuanController::class, 'destroy'])->name('penerima-bantuan.destroy');
        Route::post('/kesehatan-keluarga', [KesehatanKeluargaController::class, 'store'])->name('kesehatan-keluarga.store');
        Route::get('/kesehatan-penduduk/{kesehatanPenduduk}/edit', [KesehatanPendudukController::class, 'edit'])->name('kesehatan-penduduk.edit');
        Route::put('/kesehatan-penduduk/{kesehatanPenduduk}', [KesehatanPendudukController::class, 'update'])->name('kesehatan-penduduk.update');
        Route::post('/kesehatan-penduduk', [KesehatanPendudukController::class, 'store'])->name('kesehatan-penduduk.store');
        Route::post('/dokumen', [DokumenController::class, 'store'])->name('dokumen.store');
        Route::delete('/dokumen/{arsipDokumen}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');
    });

    Route::middleware('permission:users.manage')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    Route::middleware(['role:SUPER ADMIN,ADMIN,PIMPINAN', 'permission:reports.view'])->group(function () {
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/preview', [ReportController::class, 'preview'])->name('reports.preview');
    });
    Route::get('/laporan/export', [ReportController::class, 'export'])
        ->middleware(['role:SUPER ADMIN,ADMIN,PIMPINAN', 'permission:reports.export'])
        ->name('reports.export');
    Route::get('/laporan/export.xlsx', [ReportController::class, 'exportExcel'])
        ->middleware(['role:SUPER ADMIN,ADMIN,PIMPINAN', 'permission:reports.export'])
        ->name('reports.export.xlsx');
    Route::get('/laporan/export.pdf', [ReportController::class, 'exportPdf'])
        ->middleware(['role:SUPER ADMIN,ADMIN,PIMPINAN', 'permission:reports.export'])
        ->name('reports.export.pdf');
    Route::middleware('permission:settings.manage')->group(function () {
        Route::get('/pengaturan', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/pengaturan', [SettingsController::class, 'update'])->name('settings.update');
    });
    Route::middleware('permission:notifications.view')->group(function () {
        Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifikasi/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    });
});
