<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Models\Wilayah;
use App\Models\Aparatur;
use App\Models\Jabatan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_view_requires_report_permission(): void
    {
        $role = Role::create(['name' => 'PETUGAS']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)->get('/laporan')->assertForbidden();
        $this->actingAs($user)->get('/laporan/preview')->assertForbidden();
    }

    public function test_authorized_user_can_view_and_export_report(): void
    {
        $role = Role::create(['name' => 'PIMPINAN']);
        $permissions = Permission::insert([
            ['name' => 'reports.view', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'reports.export', 'created_at' => now(), 'updated_at' => now()],
        ]);
        $role->permissions()->sync(Permission::query()->whereIn('name', ['reports.view', 'reports.export'])->pluck('id'));
        $user = User::factory()->create(['role_id' => $role->id]);
        $lurahPosition = Jabatan::create(['nama' => 'Lurah', 'urutan' => 1, 'status_aktif' => true]);
        $kasiPosition = Jabatan::create(['nama' => 'Kasi Pemerintahan', 'urutan' => 2, 'status_aktif' => true]);
        Aparatur::create([
            'nama_lengkap' => 'HARYADI AZIS, S.STP.,M.Si',
            'nip' => '19971110 202008 1 002',
            'jabatan_id' => $lurahPosition->id,
            'status_aktif' => true,
        ]);
        Aparatur::create([
            'nama_lengkap' => 'FIRMAN, S.E',
            'nip' => '19800313 200901 1 007',
            'jabatan_id' => $kasiPosition->id,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)->get('/laporan')
            ->assertOk()
            ->assertSee('Ringkasan data dan akses cepat')
            ->assertDontSee('Hasil laporan')
            ->assertDontSee('name="wilayah_id"', false);
        $this->actingAs($user)->get('/laporan?type=keluarga')
            ->assertOk()
            ->assertSee('bss-greeting-line')
            ->assertSee('topbar-search')
            ->assertSee('Hasil laporan')
            ->assertSee('Ringkasan data dan akses cepat')
            ->assertSee('Permohonan Layanan')
            ->assertSee('Laporan Kesehatan')
            ->assertSee('Export Excel');
        $this->actingAs($user)->get('/laporan?type=penduduk')
            ->assertOk()
            ->assertSee('Laporan Kependudukan')
            ->assertSee('Total Penduduk')
            ->assertSee('Semua Lingkungan')
            ->assertSee('Berdasarkan Agama')
            ->assertSee('Berdasarkan Pendidikan')
            ->assertSee('Berdasarkan Pekerjaan');
        $this->actingAs($user)->get('/laporan/preview?type=keluarga')
            ->assertOk()
            ->assertSee('Laporan Data Kartu Keluarga')
            ->assertSee('PEMERINTAH KABUPATEN SINJAI')
            ->assertSee('HARYADI AZIS, S.STP.,M.Si')
            ->assertSee('19971110 202008 1 002')
            ->assertSee('FIRMAN, S.E')
            ->assertSee('19800313 200901 1 007')
            ->assertSee('Kasi Pemerintahan')
            ->assertSee('Cetak laporan');
        $this->actingAs($user)->get('/laporan/export?type=keluarga')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->actingAs($user)->get('/laporan/export.xlsx?type=keluarga')->assertOk();
        $this->actingAs($user)->get('/laporan/export.pdf?type=keluarga')->assertOk();
    }

    public function test_population_report_filters_and_recalculates_summary(): void
    {
        $role = Role::create(['name' => 'PIMPINAN']);
        Permission::insert([
            ['name' => 'reports.view', 'created_at' => now(), 'updated_at' => now()],
        ]);
        $role->permissions()->sync(Permission::query()->where('name', 'reports.view')->pluck('id'));
        $user = User::factory()->create(['role_id' => $role->id]);
        $region = Wilayah::create([
            'kode_wilayah' => 'TEST-001',
            'lingkungan' => 'Benteng',
            'rw' => '01',
            'rt' => '01',
            'status_aktif' => true,
        ]);
        $family = Keluarga::create([
            'no_kk' => '0000000000000001',
            'nama_kepala_keluarga' => 'Kepala Uji',
            'wilayah_id' => $region->id,
            'status_aktif' => true,
        ]);
        Penduduk::create([
            'keluarga_id' => $family->id,
            'nik' => '1000000000000001',
            'nama_lengkap' => 'Penduduk Aktif Uji',
            'hubungan_keluarga' => 'Anak',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'SMA',
            'pekerjaan_utama' => 'Pelajar',
            'status_aktif' => true,
        ]);
        Penduduk::create([
            'keluarga_id' => $family->id,
            'nik' => '1000000000000002',
            'nama_lengkap' => 'Penduduk Nonaktif Uji',
            'hubungan_keluarga' => 'Anak',
            'jenis_kelamin' => 'Perempuan',
            'status_aktif' => false,
        ]);

        $this->actingAs($user)
            ->get('/laporan?type=penduduk&lingkungan=Benteng&status=aktif&keyword=Aktif')
            ->assertOk()
            ->assertSee('Penduduk Aktif Uji')
            ->assertDontSee('Penduduk Nonaktif Uji')
            ->assertSee('Total Penduduk')
            ->assertSee('1 data');
    }
}
