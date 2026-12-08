<?php

namespace Tests\Feature;

use App\Models\Keluarga;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\Wilayah;
use App\Models\ImportBatch;
use App\Models\ImportRow;
use App\Models\Penduduk;
use App\Services\ImportMasterService;
use App\Services\ImportStagingService;
use App\Services\ImportSourceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CsvImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_user_can_upload_csv_to_staging(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'import.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);
        Wilayah::create(['kode_wilayah' => 'BKG-001', 'lingkungan' => 'Bongki', 'rw' => '001', 'rt' => '001', 'status_aktif' => true]);
        $file = UploadedFile::fake()->createWithContent('pendataan.csv', "NO KK,NIK,NAMA LENGKAP,NAMA KEPALA KELUARGA,HUBUNGAN KELUARGA,KODE WILAYAH\n7300000000000001,7300000000000002,Warga Uji,Kepala Uji,Anak,BKG-001\n");

        $this->actingAs($user)
            ->post('/import/csv', [
                'sumber' => 'CSV',
                'nama_batch' => 'Batch Uji',
                'tanggal_import' => '2026-09-19 10:00',
                'file' => $file,
            ])
            ->assertRedirect('/import');

        $this->assertDatabaseHas('import_batches', ['nama_batch' => 'Batch Uji', 'total_rows' => 1]);
        $this->assertDatabaseHas('import_rows', ['row_number' => 1, 'status' => 'CREATE']);
    }

    public function test_authorized_user_can_commit_valid_staging_row_to_master(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'import.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);
        Wilayah::create(['kode_wilayah' => 'BKG-001', 'lingkungan' => 'Bongki', 'rw' => '01', 'rt' => '01', 'status_aktif' => true]);
        $file = UploadedFile::fake()->createWithContent('penduduk.csv', "NO KK,NIK,NAMA LENGKAP,HUBUNGAN KELUARGA,NAMA KEPALA KELUARGA,NIK KEPALA KELUARGA,KODE WILAYAH\n7300000000000001,7300000000000002,Warga Uji,Anak,Kepala Uji,7300000000000003,BKG-001\n");

        $this->actingAs($user)->post('/import/csv', [
            'sumber' => 'CSV',
            'nama_batch' => 'Batch Commit Uji',
            'tanggal_import' => '2026-09-19 10:00',
            'file' => $file,
        ]);

        $batch = ImportBatch::query()->where('nama_batch', 'Batch Commit Uji')->firstOrFail();

        $this->actingAs($user)
            ->post("/import/{$batch->id}/commit")
            ->assertRedirect("/import/{$batch->id}/review");

        $this->assertDatabaseHas('keluarga', ['no_kk' => '7300000000000001', 'nama_kepala_keluarga' => 'Kepala Uji']);
        $this->assertDatabaseHas('penduduk', ['nik' => '7300000000000003', 'nama_lengkap' => 'Kepala Uji', 'hubungan_keluarga' => 'Kepala Keluarga']);
        $this->assertDatabaseHas('penduduk', ['nik' => '7300000000000002', 'nama_lengkap' => 'Warga Uji']);
        $this->assertDatabaseHas('keluarga', ['no_kk' => '7300000000000001', 'source_import_row_id' => $batch->rows()->first()->id]);
        $this->assertDatabaseHas('keluarga', ['no_kk' => '7300000000000001', 'status_verifikasi' => 'MENUNGGU_VERIFIKASI']);
        $this->assertDatabaseHas('penduduk', ['nik' => '7300000000000003', 'source_import_row_id' => $batch->rows()->first()->id]);
        $this->assertDatabaseHas('penduduk', ['nik' => '7300000000000003', 'status_verifikasi' => 'MENUNGGU_VERIFIKASI']);
        $this->assertDatabaseHas('keluarga', ['no_kk' => '7300000000000001', 'jumlah_anggota' => 1]);
        $this->assertDatabaseHas('import_rows', ['import_batch_id' => $batch->id, 'status' => 'IMPORTED']);
        $this->assertDatabaseHas('import_batches', ['id' => $batch->id, 'status' => 'IMPORTED', 'berhasil' => 1]);
    }

    public function test_import_does_not_move_existing_resident_to_another_family(): void
    {
        $wilayah = Wilayah::create(['kode_wilayah' => 'BKG-001', 'lingkungan' => 'Bongki', 'rw' => '01', 'rt' => '01', 'status_aktif' => true]);
        $family = Keluarga::create(['no_kk' => '7300000000000001', 'nama_kepala_keluarga' => 'Kepala Lama', 'wilayah_id' => $wilayah->id, 'status_aktif' => true]);
        $resident = Penduduk::create(['keluarga_id' => $family->id, 'nik' => '7300000000000002', 'nama_lengkap' => 'Bayi Lama', 'hubungan_keluarga' => 'Anak', 'status_aktif' => true]);
        $batch = ImportBatch::create(['sumber' => 'CSV', 'nama_batch' => 'Konflik NIK', 'tanggal_import' => now(), 'status' => 'REVIEW']);
        $row = ImportRow::create([
            'import_batch_id' => $batch->id,
            'row_number' => 1,
            'raw_data' => ['no_kk' => '7300000000000009', 'nik' => $resident->nik, 'nama_lengkap' => 'Bayi Lama', 'hubungan_keluarga' => 'Anak', 'kode_wilayah' => 'BKG-001'],
            'status' => 'CREATE',
        ]);

        $result = app(ImportMasterService::class)->commit($batch->fresh());

        $this->assertSame(0, $result['imported']);
        $this->assertSame(1, $result['failed']);
        $this->assertSame($family->id, $resident->fresh()->keluarga_id);
        $this->assertSame('ERROR', $row->fresh()->status);
    }

    public function test_excel_serial_date_is_normalized_for_review(): void
    {
        $normalized = app(ImportStagingService::class)->normalize([
            'TANGGAL LAHIR_2' => 45640,
        ]);

        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', $normalized['tanggal_lahir_2']);
    }

    public function test_import_sources_share_the_same_row_mapping(): void
    {
        $rows = app(ImportSourceService::class)->fromRows([
            ['NO KK', 'NIK'],
            ['7300000000000001', '7300000000000002'],
        ]);

        $this->assertSame([['NO KK' => '7300000000000001', 'NIK' => '7300000000000002']], $rows);
    }

    public function test_identifier_values_are_normalized_as_sixteen_digit_strings(): void
    {
        $normalized = app(ImportStagingService::class)->normalize([
            'NIK' => '7307051703210006',
            'NIK KEPALA KELUARGA' => '7307051703210006',
        ]);

        $this->assertSame('7307051703210006', $normalized['nik']);
        $this->assertSame('7307051703210006', $normalized['nik_kepala_keluarga']);
    }

    public function test_authorized_user_can_edit_a_staging_row_from_review(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'import.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);
        Wilayah::create(['kode_wilayah' => 'BKG-001', 'lingkungan' => 'Bongki', 'rw' => '001', 'rt' => '001', 'status_aktif' => true]);
        $batch = ImportBatch::create([
            'sumber' => 'Excel',
            'nama_batch' => 'Batch Edit Uji',
            'tanggal_import' => '2026-09-19 10:00',
            'status' => 'REVIEW',
            'imported_by' => $user->id,
        ]);
        $row = ImportRow::create([
            'import_batch_id' => $batch->id,
            'row_number' => 1,
            'raw_data' => ['no_kk' => '7300000000000001', 'nik' => '7300000000000002', 'nama_lengkap' => 'Nama Lama', 'hubungan_keluarga' => 'Anak', 'kode_wilayah' => 'BKG-001'],
            'status' => 'CREATE',
        ]);

        $this->actingAs($user)
            ->put("/import/row/{$row->id}", ['raw_data' => ['nama_lengkap' => 'Nama Baru']])
            ->assertRedirect("/import/{$batch->id}/review");

        $this->assertDatabaseHas('import_rows', ['id' => $row->id, 'status' => 'CREATE']);
        $this->assertSame('Nama Baru', ImportRow::find($row->id)->raw_data['nama_lengkap']);
    }

    public function test_primary_rw_value_is_not_overwritten_by_empty_numbered_rw_fields(): void
    {
        $normalized = app(ImportStagingService::class)->normalize([
            'R_W_BERAPA?' => '001 (A. Bahtiar Bado)',
            'R_W_BERAPA?2' => null,
            'R_T_BERAPA?' => '001 (Kalmawati)',
        ]);

        $this->assertSame('001', $normalized['rw']);
        $this->assertSame('001', $normalized['rt']);
    }

    public function test_income_range_values_are_standardized_to_rounded_buckets(): void
    {
        $normalized = app(ImportStagingService::class)->normalize([
            'PENGHASILAN_KEPALA' => 'Rp 2.500.001',
            'PENGHASILAN_KELUARGA' => 'Rp 5.000.001',
        ]);

        $this->assertSame(2500000, $normalized['penghasilan_kepala']);
        $this->assertSame(5000000, $normalized['penghasilan_keluarga']);
    }

    public function test_family_detail_page_loads(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'domain.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create(['kode_wilayah' => 'BKG-001', 'lingkungan' => 'Bongki', 'rw' => '001', 'rt' => '001', 'status_aktif' => true]);
        $keluarga = Keluarga::create([
            'no_kk' => '7300000000000001',
            'nik_kepala_keluarga' => '7300000000000002',
            'nama_kepala_keluarga' => 'Kepala Uji',
            'wilayah_id' => $wilayah->id,
            'alamat_lengkap' => 'Jl. Uji',
            'jumlah_anggota' => 2,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->get("/keluarga/{$keluarga->id}")
            ->assertOk()
            ->assertSee('Kepala Uji')
            ->assertSee('Detail Keluarga');
    }

    public function test_penduduk_and_house_detail_pages_load(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'domain.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create(['kode_wilayah' => 'BKG-001', 'lingkungan' => 'Bongki', 'rw' => '001', 'rt' => '001', 'status_aktif' => true]);
        $keluarga = Keluarga::create([
            'no_kk' => '7300000000000001',
            'nik_kepala_keluarga' => '7300000000000002',
            'nama_kepala_keluarga' => 'Kepala Uji',
            'wilayah_id' => $wilayah->id,
            'alamat_lengkap' => 'Jl. Uji',
            'jumlah_anggota' => 2,
            'status_aktif' => true,
        ]);
        $penduduk = $keluarga->penduduk()->create([
            'nik' => '7300000000000003',
            'nama_lengkap' => 'Warga Uji',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);
        $rumah = $keluarga->rumah()->create([
            'status_kepemilikan' => 'Milik Sendiri',
            'kondisi_umum' => 'Baik',
            'rawan_banjir' => false,
        ]);

        $this->actingAs($user)
            ->get("/penduduk/{$penduduk->id}")
            ->assertOk()
            ->assertSee('Detail Penduduk')
            ->assertSee('Warga Uji');

        $this->actingAs($user)
            ->get("/rumah/{$rumah->id}")
            ->assertOk()
            ->assertSee('Detail Rumah')
            ->assertSee('Milik Sendiri');
    }
}