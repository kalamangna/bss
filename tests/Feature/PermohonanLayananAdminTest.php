<?php

namespace Tests\Feature;

use App\Models\JenisLayananPublik;
use App\Models\Aparatur;
use App\Models\Jabatan;
use App\Models\Keluarga;
use App\Models\Permission;
use App\Models\PermohonanLayanan;
use App\Models\Penduduk;
use App\Models\Role;
use App\Models\User;
use App\Models\Wilayah;
use Database\Seeders\JenisLayananPublikSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PermohonanLayananAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_user_can_filter_and_view_application_details(): void
    {
        $this->seed(JenisLayananPublikSeeder::class);
        $user = $this->userWithPermissions(['service-applications.view']);
        $application = $this->createRequestRecord();
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-TEST-01',
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010001',
            'nama_kepala_keluarga' => 'Kepala Uji',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
        $penduduk = Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => $application->nik_pemohon,
            'nama_lengkap' => $application->nama_pemohon,
            'hubungan_keluarga' => 'Kepala Keluarga',
            'tempat_lahir' => 'SUKABUMI',
            'tanggal_lahir' => '2017-05-12',
            'status_aktif' => true,
        ]);
        $application->update(['penduduk_id' => $penduduk->id]);

        $this->actingAs($user)
            ->get(route('permohonan-layanan.index', ['search' => $application->nomor_permohonan, 'status' => 'MENUNGGU', 'pemohon' => 'bongki']))
            ->assertOk()
            ->assertSee('service-layout', false)
            ->assertSee('admin-glass-page', false)
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('Persuratan')
            ->assertSee('admin-glass-card-grid grid gap-4', false)
            ->assertSee($application->nomor_permohonan)
            ->assertSee('Permohonan')
            ->assertSee('aria-label="Lihat detail permohonan '.$application->nomor_permohonan.'"', false);

        $this->get(route('permohonan-layanan.show', $application))
            ->assertOk()
            ->assertSee('service-layout', false)
            ->assertSee('admin-glass-page', false)
            ->assertSee($application->nama_pemohon)
            ->assertSee($application->nik_pemohon)
            ->assertSee('Sukabumi, 12 Mei 2017')
            ->assertSee($application->created_at->locale('id')->translatedFormat('d F Y'))
            ->assertSee('Informasi Surat')
            ->assertSee('Data Pemohon')
            ->assertSee('Detail Layanan')
            ->assertSee('Lampiran Dokumen')
            ->assertSee('Aksi &amp; Status', false)
            ->assertSee('Preview &amp; Cetak Surat', false)
            ->assertDontSee('target="_blank"', false)
            ->assertSee('Riwayat Pelayanan')
            ->assertSee('Permohonan Dibuat')
            ->assertDontSee('Edit Permohonan')
            ->assertDontSee('Hapus Permohonan');
    }

    public function test_authorized_user_can_preview_the_copied_sipbongki_letter_template(): void
    {
        $this->seed(JenisLayananPublikSeeder::class);
        $user = $this->userWithPermissions(['service-applications.view']);
        $application = $this->createRequestRecord();
        $application->update([
            'data_layanan' => [
                'nama_usaha' => 'TOKO ARSYA',
                'jenis_usaha' => 'Perdagangan',
                'alamat_usaha' => 'Jl. AP Pettarani',
                'lama_usaha' => '1 Tahun',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'SUKABUMI',
                'tanggal_lahir' => '2017-05-12',
            ],
        ]);

        $this->actingAs($user)
            ->get(route('permohonan-layanan.print', $application))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/html; charset=UTF-8')
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertSee('PEMERINTAH KABUPATEN SINJAI')
            ->assertSee('SURAT KETERANGAN USAHA')
            ->assertSee('Bongki, '.\Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y'))
            ->assertSee('Bongki Smart Service')
            ->assertSee('Pratinjau Surat')
            ->assertSee('Kembali ke Detail')
            ->assertSee('href="'.route('permohonan-layanan.show', $application).'"', false)
            ->assertSee('Cetak Surat')
            ->assertSee('Nama Usaha')
            ->assertSee('TOKO ARSYA')
            ->assertSee('Sukabumi,')
            ->assertSee('12 Mei 2017')
            ->assertSee('Lama Usaha')
            ->assertSee('<td>Jenis Kelamin</td>', false)
            ->assertSee('Perempuan')
            ->assertSee('window.print()', false)
            ->assertSee('logo/logo.png');
    }

    public function test_each_public_service_uses_its_copied_sipbongki_template(): void
    {
        $this->seed(JenisLayananPublikSeeder::class);
        $user = $this->userWithPermissions(['service-applications.view']);
        $application = $this->createRequestRecord();
        $serviceViews = [
            'keterangan-usaha' => ['data' => ['nama_usaha' => 'Toko Uji', 'jenis_usaha' => 'Perdagangan', 'alamat_usaha' => 'Jalan Uji', 'lama_usaha' => '2 tahun'], 'content' => 'Nama Usaha'],
            'belum-menikah' => ['data' => [], 'content' => 'belum pernah menikah'],
            'domisili' => ['data' => ['alamat_asal' => 'Alamat Asal', 'rt' => '001', 'rw' => '002', 'status_tempat_tinggal' => 'Kontrak', 'lama_tinggal' => '2 tahun'], 'content' => 'Alamat Domisili'],
            'keterangan-kematian' => ['data' => ['nama_almarhum' => 'Nama Almarhum', 'hubungan_pelapor' => 'Anak', 'hari_meninggal' => 'Senin', 'tanggal_meninggal' => '2026-10-28', 'jam_meninggal' => '10:30', 'tempat_meninggal' => 'Rumah', 'penyebab_kematian' => 'Sakit'], 'content' => 'Telah meninggal dunia pada'],
            'orang-yang-sama' => ['data' => ['nama_lain' => 'Nama Dokumen', 'jenis_dokumen' => 'Ijazah', 'nomor_dokumen' => '12345', 'keterangan_perbedaan' => 'Perbedaan ejaan'], 'content' => 'Nama Dalam Dokumen'],
            'tidak-mampu' => ['data' => [], 'content' => 'Kurang Mampu'],
        ];

        $this->actingAs($user);
        foreach ($serviceViews as $slug => $expected) {
            $service = JenisLayananPublik::query()->where('slug', $slug)->firstOrFail();
            $application->update([
                'jenis_layanan_id' => $service->id,
                'data_layanan' => $expected['data'],
            ]);

            $this->get(route('permohonan-layanan.print', $application))
                ->assertOk()
                ->assertSee($expected['content']);
        }
    }

    public function test_status_must_follow_processing_order_and_is_audited(): void
    {
        $this->seed(JenisLayananPublikSeeder::class);
        $user = $this->userWithPermissions(['service-applications.view', 'service-applications.manage']);
        $application = $this->createRequestRecord();

        $this->actingAs($user)
            ->from(route('permohonan-layanan.show', $application))
            ->post(route('permohonan-layanan.status', $application), ['status' => 'SELESAI'])
            ->assertRedirect(route('permohonan-layanan.show', $application))
            ->assertSessionHasErrors('status');

        $this->assertSame('MENUNGGU', $application->fresh()->status);
        $this->assertDatabaseCount('audit_logs', 0);

        $this->post(route('permohonan-layanan.status', $application), ['status' => 'DIPROSES'])
            ->assertRedirect(route('permohonan-layanan.show', $application));

        $this->post(route('permohonan-layanan.status', $application), ['status' => 'SELESAI'])
            ->assertRedirect(route('permohonan-layanan.show', $application));

        $this->assertSame('SELESAI', $application->fresh()->status);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'table_name' => 'permohonan_layanan',
            'record_id' => $application->id,
        ]);
        $this->get(route('permohonan-layanan.show', $application))
            ->assertOk()
            ->assertSee('Status diperbarui: SELESAI')
            ->assertSee('DIPROSES → SELESAI');

        $this->from(route('permohonan-layanan.show', $application))
            ->post(route('permohonan-layanan.status', $application), ['status' => 'DITOLAK'])
            ->assertRedirect(route('permohonan-layanan.show', $application))
            ->assertSessionHasErrors('status');
    }

    public function test_private_document_preview_requires_matching_application(): void
    {
        Storage::fake('private_uploads');
        $this->seed(JenisLayananPublikSeeder::class);
        $user = $this->userWithPermissions(['service-applications.view']);
        $application = $this->createRequestRecord();
        $otherApplication = $this->createRequestRecord('BSS-202610-OTHER');
        $path = 'permohonan/test/ktp.pdf';
        Storage::disk('private_uploads')->put($path, 'private file');
        $document = $application->dokumen()->create([
            'jenis_dokumen' => 'ktp',
            'nama_file' => 'ktp.pdf',
            'path_file' => $path,
            'mime_type' => 'application/pdf',
            'ukuran_file' => 12,
        ]);

        $this->actingAs($user)
            ->get(route('permohonan-layanan.document', [$application, $document]))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline')
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->get(route('permohonan-layanan.document', [$otherApplication, $document]))
            ->assertNotFound();
    }

    public function test_user_without_permission_cannot_access_applications(): void
    {
        $this->seed(JenisLayananPublikSeeder::class);
        $user = User::factory()->create(['role_id' => Role::query()->create(['name' => 'PETUGAS'])->id]);

        $this->actingAs($user)->get(route('permohonan-layanan.index'))->assertForbidden();
    }

    public function test_admin_can_assign_signer_and_save_internal_note(): void
    {
        $this->seed(JenisLayananPublikSeeder::class);
        $user = $this->userWithPermissions([
            'service-applications.view',
            'service-applications.manage',
        ]);
        $application = $this->createRequestRecord();
        $position = Jabatan::query()->create(['nama' => 'Lurah', 'urutan' => 1, 'status_aktif' => true]);
        $signer = Aparatur::query()->create([
            'nama_lengkap' => 'Aparatur Penandatangan',
            'jabatan_id' => $position->id,
            'urutan' => 1,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->post(route('permohonan-layanan.signer', $application), ['penandatangan_id' => $signer->id])
            ->assertRedirect(route('permohonan-layanan.show', $application));
        $this->assertSame($signer->id, $application->fresh()->penandatangan_id);

        $this->post(route('permohonan-layanan.note', $application), ['catatan_internal' => 'Periksa kelengkapan berkas'])
            ->assertRedirect(route('permohonan-layanan.show', $application));
        $this->assertSame('Periksa kelengkapan berkas', $application->fresh()->catatan_internal);
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'permohonan_layanan',
            'record_id' => $application->id,
        ]);

        $this->get(route('permohonan-layanan.show', $application))
            ->assertOk()
            ->assertSee('Aparatur Penandatangan')
            ->assertSee('Periksa kelengkapan berkas');
    }

    public function test_signer_options_are_limited_to_lurah_seklur_and_kasi(): void
    {
        $this->seed(JenisLayananPublikSeeder::class);
        $user = $this->userWithPermissions([
            'service-applications.view',
            'service-applications.manage',
        ]);
        $application = $this->createRequestRecord();
        $positions = [
            'Lurah' => 'Lurah Uji',
            'Sekretaris Lurah' => 'Seklur Uji',
            'Kasi Pemerintahan' => 'Kasi Uji',
            'Staf Seksi Pelayanan Umum' => 'Staf Uji',
            'Kepala Lingkungan Bongki' => 'Kepala Lingkungan Uji',
        ];
        $signers = [];

        foreach ($positions as $positionName => $signerName) {
            $position = Jabatan::query()->create([
                'nama' => $positionName,
                'urutan' => count($signers) + 1,
                'status_aktif' => true,
            ]);
            $signers[$positionName] = Aparatur::query()->create([
                'nama_lengkap' => $signerName,
                'jabatan_id' => $position->id,
                'urutan' => count($signers) + 1,
                'status_aktif' => true,
            ]);
        }

        $this->actingAs($user)
            ->get(route('permohonan-layanan.show', $application))
            ->assertOk()
            ->assertSee('Lurah Uji')
            ->assertSee('Seklur Uji')
            ->assertSee('Kasi Uji')
            ->assertDontSee('Staf Uji')
            ->assertDontSee('Kepala Lingkungan Uji');

        $this->from(route('permohonan-layanan.show', $application))
            ->post(route('permohonan-layanan.signer', $application), [
                'penandatangan_id' => $signers['Staf Seksi Pelayanan Umum']->id,
            ])
            ->assertRedirect(route('permohonan-layanan.show', $application))
            ->assertSessionHasErrors('penandatangan_id');

        $this->assertNull($application->fresh()->penandatangan_id);
    }

    public function test_admin_can_edit_application_fields_and_audit_changed_values(): void
    {
        $this->seed(JenisLayananPublikSeeder::class);
        $user = $this->userWithPermissions([
            'service-applications.view',
            'service-applications.edit',
        ]);
        $application = $this->createRequestRecord();
        $this->actingAs($user)
            ->get(route('permohonan-layanan.edit', $application))
            ->assertOk()
            ->assertSee('service-layout', false)
            ->assertSee('admin-glass-page', false)
            ->assertSee('Edit Permohonan')
            ->assertSee('7301010101010001');

        $this->from(route('permohonan-layanan.edit', $application))
            ->put(route('permohonan-layanan.update', $application), [
                'nama_pemohon' => 'Nama Diperbarui',
                'nik_pemohon' => '7301010101010002',
                'nomor_telepon' => '081234567891',
                'alamat_pemohon' => 'Alamat Baru',
                'uraian_permohonan' => 'Keperluan yang diperbarui',
                'data_layanan' => [
                    'nama_usaha' => 'Usaha Baru',
                    'warga_kelurahan' => '2',
                ],
            ])->assertRedirect(route('permohonan-layanan.edit', $application))
            ->assertSessionHasErrors('data_layanan.warga_kelurahan');
        $this->assertSame('Warga Uji', $application->fresh()->nama_pemohon);

        $this->put(route('permohonan-layanan.update', $application), [
            'nama_pemohon' => 'Nama Diperbarui',
            'nik_pemohon' => '7301010101010002',
            'nomor_telepon' => '081234567891',
            'alamat_pemohon' => 'Alamat Baru',
            'uraian_permohonan' => 'Keperluan yang diperbarui',
            'data_layanan' => [
                'nama_usaha' => 'Usaha Baru',
                'warga_kelurahan' => '1',
            ],
        ])->assertRedirect(route('permohonan-layanan.show', $application));

        $application->refresh();
        $this->assertSame('Nama Diperbarui', $application->nama_pemohon);
        $this->assertSame('7301010101010002', $application->nik_pemohon);
        $this->assertSame('Usaha Baru', $application->data_layanan['nama_usaha']);
        $this->assertTrue($application->data_layanan['warga_kelurahan']);
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'permohonan_layanan',
            'record_id' => $application->id,
        ]);
    }

    public function test_admin_can_delete_application_and_private_documents_with_audit_record(): void
    {
        Storage::fake('private_uploads');
        $this->seed(JenisLayananPublikSeeder::class);
        $user = $this->userWithPermissions([
            'service-applications.view',
            'service-applications.delete',
        ]);
        $application = $this->createRequestRecord();
        $path = 'permohonan/test/delete.pdf';
        Storage::disk('private_uploads')->put($path, 'private file');
        $application->dokumen()->create([
            'jenis_dokumen' => 'identity',
            'nama_file' => 'delete.pdf',
            'path_file' => $path,
            'mime_type' => 'application/pdf',
            'ukuran_file' => 12,
        ]);

        $this->actingAs($user)
            ->delete(route('permohonan-layanan.destroy', $application))
            ->assertRedirect(route('permohonan-layanan.index'));

        $this->assertDatabaseMissing('permohonan_layanan', ['id' => $application->id]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'DELETE',
            'table_name' => 'permohonan_layanan',
            'record_id' => $application->id,
        ]);
        Storage::disk('private_uploads')->assertMissing($path);
    }

    private function userWithPermissions(array $permissionNames): User
    {
        $role = Role::query()->create(['name' => 'ADMIN']);
        foreach ($permissionNames as $permissionName) {
            $role->permissions()->attach(Permission::query()->firstOrCreate(['name' => $permissionName]));
        }

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function createRequestRecord(?string $number = null): PermohonanLayanan
    {
        $service = JenisLayananPublik::query()->where('slug', 'keterangan-usaha')->firstOrFail();

        return PermohonanLayanan::query()->create([
            'nomor_permohonan' => $number ?? 'BSS-202610-'.strtoupper(fake()->unique()->bothify('????####')),
            'kode_pelacakan_hash' => hash('sha256', fake()->unique()->sha1()),
            'jenis_layanan_id' => $service->id,
            'nama_pemohon' => 'Warga Uji',
            'nik_pemohon' => '7301010101010001',
            'nomor_telepon' => '081234567890',
            'alamat_pemohon' => 'Jalan Uji',
            'uraian_permohonan' => 'Keperluan usaha',
            'data_layanan' => ['nama_usaha' => 'Usaha Uji', 'warga_kelurahan' => true],
            'status' => 'MENUNGGU',
        ]);
    }
}
