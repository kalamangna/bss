<?php

namespace Tests\Feature;

use App\Models\JenisLayananPublik;
use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Models\PermohonanLayanan;
use App\Models\Role;
use App\Models\SystemNotification;
use App\Models\User;
use App\Models\Wilayah;
use Database\Seeders\JenisLayananPublikSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicLayananTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_and_application_form_are_available_without_login(): void
    {
        $this->seed(JenisLayananPublikSeeder::class);
        $layanan = JenisLayananPublik::query()->where('slug', 'keterangan-usaha')->firstOrFail();

        $layananAktif = JenisLayananPublik::query()->where('status_aktif', true)->orderBy('urutan')->get();
        $this->assertCount(6, $layananAktif);

        $catalog = $this->get('/')
            ->assertOk()
            ->assertSee('Layanan Administrasi')
            ->assertSee('status-modal')
            ->assertSee('name="nomor_permohonan"', false)
            ->assertDontSee('name="kode_pelacakan"', false)
            ->assertSee('backdrop-blur-sm')
            ->assertSee('.public-dark .public-site main button', false)
            ->assertSee('background-color: #a85b32 !important', false)
            ->assertSee('background-color: #123c35 !important', false);

        foreach ($layananAktif as $jenisLayanan) {
            $catalog->assertSee($jenisLayanan->nama_layanan);
            $this->get(route('public.layanan.apply', $jenisLayanan))->assertOk();
        }

        $this->get(route('public.layanan.apply', $layanan))
            ->assertSee('Surat pengantar RT/RW/Kepala Lingkungan')
            ->assertSee('Nama usaha')
            ->assertSee('Langkah 1: Identitas Pemohon')
            ->assertSee('Langkah <span data-current-step>1</span> dari <span data-total-steps>4</span>', false)
            ->assertSee('Langkah <span data-step-heading>2</span>: Data Usaha', false)
            ->assertSeeInOrder(['Data Pemohon', 'Nama lengkap pemohon', 'Nama usaha', 'Keperluan'])
            ->assertSee('Penduduk Bongki')
            ->assertSee('Penduduk Luar Bongki')
            ->assertSee('Lanjutkan &amp; Isi Data Manual', false)
            ->assertSee('data-form-step="manual"', false)
            ->assertSee('Isi Data Manual')
            ->assertSee('name="jenis_kelamin"', false)
            ->assertSee('name="tempat_lahir"', false)
            ->assertSee('name="tanggal_lahir"', false)
            ->assertSee('Pilih Pekerjaan')
            ->assertSee('name="email"', false)
            ->assertSee('NIK', false)
            ->assertSee('Cari NIK')
            ->assertSee('Data Kependudukan Terverifikasi')
            ->assertSee('Belum tersedia pada data kependudukan BSS.')
            ->assertSee('Keperluan')
            ->assertSee('Data Pemohon')
            ->assertSee('Lanjut ke Langkah 3')
            ->assertSee('Langkah <span data-step-heading>3</span>: Upload Dokumen', false)
            ->assertSee('Unggah dokumen persyaratan berikut untuk Surat Keterangan Usaha:')
            ->assertSee('KTP pemohon')
            ->assertSee('Kartu Keluarga')
            ->assertSee('Surat pengantar RT/RW/Kepala Lingkungan')
            ->assertSee('Foto atau dokumen tempat usaha')
            ->assertSee('JPG, PNG, atau PDF maksimal 2MB.')
            ->assertSee('Lanjut ke Langkah 4')
            ->assertSee('Dokumen Pendukung')
            ->assertSeeInOrder(['Upload KTP', 'Upload KK', 'Surat pengantar RT/RW/Kepala Lingkungan', 'Foto atau dokumen tempat usaha'])
            ->assertSee('Belum dipilih')
            ->assertSee('persetujuan_data');

        $this->get(route('public.layanan.apply', $layananAktif->firstWhere('slug', 'keterangan-kematian')))
            ->assertSee('Nama almarhum atau almarhumah')
            ->assertSee('Penyebab kematian');
    }

    public function test_business_service_nik_lookup_returns_only_the_resident_card_fields(): void
    {
        $this->seed(JenisLayananPublikSeeder::class);
        $layanan = JenisLayananPublik::query()->where('slug', 'keterangan-usaha')->firstOrFail();
        $penduduk = $this->createPenduduk('7301010101010001');

        $this->postJson(route('public.layanan.lookup-nik', $layanan), ['nik' => $penduduk->nik, 'tanggal_lahir' => '1990-01-02'])
            ->assertOk()
            ->assertExactJson([
                'found' => true,
                'resident' => [
                    'nik' => $penduduk->nik,
                    'nama' => 'Warga Uji',
                    'tempat_lahir' => 'Sinjai',
                    'tanggal_lahir' => '1990-01-02',
                    'jenis_kelamin' => 'Laki-laki',
                    'agama' => 'Islam',
                    'pekerjaan' => 'Wiraswasta',
                    'alamat' => 'Jalan Uji',
                    'lingkungan' => 'Benteng',
                    'rw' => '001',
                    'rt' => '001',
                ],
            ])
            ->assertJsonMissingPath('resident.no_kk')
            ->assertJsonMissingPath('resident.id');

        $this->postJson(route('public.layanan.lookup-nik', $layanan), ['nik' => '7301010101019999', 'tanggal_lahir' => '1990-01-02'])
            ->assertOk()
            ->assertExactJson(['found' => false]);

        $this->postJson(route('public.layanan.lookup-nik', $layanan), ['nik' => $penduduk->nik, 'tanggal_lahir' => '1991-01-02'])
            ->assertOk()
            ->assertExactJson(['found' => false]);

        $this->postJson(route('public.layanan.lookup-nik', $layanan), ['nik' => '123', 'tanggal_lahir' => '1990-01-02'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('nik');
    }

    public function test_public_request_saves_private_documents_and_can_be_tracked(): void
    {
        Storage::fake('private_uploads');
        $this->seed(JenisLayananPublikSeeder::class);
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create(['role_id' => Role::query()->where('name', 'ADMIN')->value('id')]);
        $petugas = User::factory()->create(['role_id' => Role::query()->where('name', 'PETUGAS')->value('id')]);
        $layanan = JenisLayananPublik::query()->where('slug', 'keterangan-usaha')->firstOrFail();

        $this->post(route('public.layanan.store', $layanan), $this->validApplication(true))
            ->assertRedirect(route('public.layanan.submitted'));

        $this->assertDatabaseCount('permohonan_layanan', 1);
        $this->assertDatabaseCount('system_notifications', 2);
        $permohonan = PermohonanLayanan::query()->with('dokumen')->firstOrFail();
        $notification = SystemNotification::query()->where('user_id', $admin->id)->firstOrFail();
        $this->assertSame('Permohonan layanan baru', $notification->title);
        $this->assertSame(route('permohonan-layanan.show', $permohonan), $notification->action_url);
        $petugasNotification = SystemNotification::query()->where('user_id', $petugas->id)->firstOrFail();

        $this->assertSame('MENUNGGU', $permohonan->status);
        $this->assertSame(4, $permohonan->dokumen->count());
        $this->assertSame('Usaha Warga', $permohonan->data_layanan['nama_usaha']);
        $this->assertFalse($permohonan->data_layanan['warga_kelurahan']);
        $this->assertSame('Sinjai', $permohonan->data_layanan['tempat_lahir']);
        $this->assertSame('1990-01-02', $permohonan->data_layanan['tanggal_lahir']);
        $this->assertSame('Perempuan', $permohonan->data_layanan['jenis_kelamin']);
        $this->assertSame('Wiraswasta', $permohonan->data_layanan['pekerjaan']);
        $this->assertSame('pemohon@example.com', $permohonan->data_layanan['email']);
        $this->assertNull($permohonan->penduduk_id);

        foreach ($permohonan->dokumen as $dokumen) {
            Storage::disk('private_uploads')->assertExists($dokumen->path_file);
            $this->assertStringNotContainsString('public/', $dokumen->path_file);
        }

        $trackingCode = session('public_layanan_submission')['kode_pelacakan'];
        $this->get(route('public.layanan.submitted'))
            ->assertOk()
            ->assertSee('Permohonan Berhasil Dikirim')
            ->assertSee($permohonan->nomor_permohonan)
            ->assertSee('Keterangan Usaha')
            ->assertSee('Warga Bongki')
            ->assertSee('123456******3456')
            ->assertSee('WITA')
            ->assertSee('MENUNGGU')
            ->assertSee('Menunggu Verifikasi')
            ->assertSee('Buat Permohonan Baru')
            ->assertDontSee($trackingCode)
            ->assertDontSee('1234567890123456');
        $this->assertSame(hash('sha256', $trackingCode), $permohonan->kode_pelacakan_hash);
        $this->assertNotSame($trackingCode, $permohonan->kode_pelacakan_hash);

        $this->post(route('public.layanan.status.check'), ['nomor_permohonan' => $permohonan->nomor_permohonan])
            ->assertRedirect(route('public.layanan.status'))
            ->assertSessionHas('public_layanan_status');

        $this->get(route('public.layanan.status'))
            ->assertOk()
            ->assertSee($permohonan->nomor_permohonan)
            ->assertSee('MENUNGGU')
            ->assertSee('Riwayat proses')
            ->assertSee('Permohonan diterima')
            ->assertDontSee('1234567890123456');

        $notification->update(['read_at' => now()]);
        $this->actingAs($admin)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Permohonan Surat')
            ->assertSee('status=MENUNGGU', false)
            ->assertSee($permohonan->nomor_permohonan);
        $this->get(route('permohonan-layanan.index', ['status' => 'MENUNGGU']))
            ->assertOk()
            ->assertSee($permohonan->nomor_permohonan);

        $this->actingAs($admin)
            ->post(route('permohonan-layanan.status', $permohonan), ['status' => 'DIPROSES'])
            ->assertRedirect(route('permohonan-layanan.show', $permohonan));

        $this->post(route('public.layanan.status.check'), [
            'nomor_permohonan' => $permohonan->nomor_permohonan,
            'from_home' => '1',
        ])->assertRedirect(route('public.layanan.status'))
            ->assertSessionHas('public_layanan_status');

        $this->get(route('public.layanan.status'))
            ->assertOk()
            ->assertSee('Status Permohonan')
            ->assertSee('Nama Pemohon')
            ->assertSee('NIK Pemohon')
            ->assertSee('Warga Bongki')
            ->assertSee('DIPROSES')
            ->assertSee('Riwayat proses')
            ->assertSee('Menunggu')
            ->assertSee('Diproses');

        $this->actingAs($admin)
            ->post(route('notifications.read', $notification))
            ->assertRedirect(route('notifications.index'));
        $this->assertNotNull($notification->fresh()->read_at);
        $this->assertNull($petugasNotification->fresh()->read_at);
    }

    public function test_invalid_request_is_not_saved(): void
    {
        Storage::fake('private_uploads');
        $this->seed(JenisLayananPublikSeeder::class);
        $layanan = JenisLayananPublik::query()->where('slug', 'belum-menikah')->firstOrFail();

        $this->from(route('public.layanan.apply', $layanan))
            ->post(route('public.layanan.store', $layanan), [
                ...$this->validApplication(),
                'nik_pemohon' => '123',
                'persetujuan_data' => null,
            ])
            ->assertRedirect(route('public.layanan.apply', $layanan))
            ->assertSessionHasErrors(['nik_pemohon', 'persetujuan_data']);

        $this->assertDatabaseCount('permohonan_layanan', 0);
        $this->assertDatabaseCount('system_notifications', 0);
        $this->assertSame([], Storage::disk('private_uploads')->allFiles());
    }

    public function test_business_service_requires_business_address_duration_and_purpose(): void
    {
        Storage::fake('private_uploads');
        $this->seed(JenisLayananPublikSeeder::class);
        $layanan = JenisLayananPublik::query()->where('slug', 'keterangan-usaha')->firstOrFail();
        $application = $this->validApplication(true);
        unset($application['alamat_usaha'], $application['lama_usaha'], $application['uraian_permohonan']);

        $this->from(route('public.layanan.apply', $layanan))
            ->post(route('public.layanan.store', $layanan), $application)
            ->assertRedirect(route('public.layanan.apply', $layanan))
            ->assertSessionHasErrors(['alamat_usaha', 'lama_usaha', 'uraian_permohonan']);

        $this->get(route('public.layanan.apply', $layanan))
            ->assertOk()
            ->assertSee('data-total-steps>5</span>', false)
            ->assertSee('data-initial-step="3"', false);

        $this->assertDatabaseCount('permohonan_layanan', 0);
        $this->assertSame([], Storage::disk('private_uploads')->allFiles());
    }

    public function test_non_resident_business_application_requires_manual_identity_details(): void
    {
        Storage::fake('private_uploads');
        $this->seed(JenisLayananPublikSeeder::class);
        $layanan = JenisLayananPublik::query()->where('slug', 'keterangan-usaha')->firstOrFail();
        $application = $this->validApplication(true);
        unset($application['jenis_kelamin'], $application['tempat_lahir'], $application['tanggal_lahir'], $application['pekerjaan']);

        $this->from(route('public.layanan.apply', $layanan))
            ->post(route('public.layanan.store', $layanan), $application)
            ->assertRedirect(route('public.layanan.apply', $layanan))
            ->assertSessionHasErrors(['jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'pekerjaan']);

        $this->assertDatabaseCount('permohonan_layanan', 0);
        $this->assertSame([], Storage::disk('private_uploads')->allFiles());
    }

    public function test_non_resident_business_step_hides_resident_applicant_fields(): void
    {
        $this->seed(JenisLayananPublikSeeder::class);
        $layanan = JenisLayananPublik::query()->where('slug', 'keterangan-usaha')->firstOrFail();

        $this->withSession(['_old_input' => ['warga_kelurahan' => '0']])
            ->get(route('public.layanan.apply', $layanan))
            ->assertOk()
            ->assertSee('data-resident-applicant-fields  hidden', false);
    }

    public function test_business_name_cannot_be_a_duration_value(): void
    {
        Storage::fake('private_uploads');
        $this->seed(JenisLayananPublikSeeder::class);
        $layanan = JenisLayananPublik::query()->where('slug', 'keterangan-usaha')->firstOrFail();
        $application = $this->validApplication(true);
        $application['nama_usaha'] = '2 Tahun';

        $this->from(route('public.layanan.apply', $layanan))
            ->post(route('public.layanan.store', $layanan), $application)
            ->assertRedirect(route('public.layanan.apply', $layanan))
            ->assertSessionHasErrors([
                'nama_usaha' => 'Nama usaha harus berisi nama usaha, bukan lama usaha.',
            ]);

        $this->assertDatabaseCount('permohonan_layanan', 0);
    }

    public function test_business_service_requires_database_match_for_bongki_resident(): void
    {
        Storage::fake('private_uploads');
        $this->seed(JenisLayananPublikSeeder::class);
        $layanan = JenisLayananPublik::query()->where('slug', 'keterangan-usaha')->firstOrFail();
        $penduduk = $this->createPenduduk('7301010101010002');

        $this->post(route('public.layanan.store', $layanan), [
            ...$this->validApplication(true),
            'nik_pemohon' => $penduduk->nik,
            'warga_kelurahan' => '1',
        ])->assertRedirect(route('public.layanan.submitted'));

        $permohonan = PermohonanLayanan::query()->firstOrFail();
        $this->assertSame($penduduk->id, $permohonan->penduduk_id);
        $this->assertTrue($permohonan->data_layanan['warga_kelurahan']);

        $this->post(route('public.layanan.store', $layanan), [
            ...$this->validApplication(true),
            'nik_pemohon' => '7301010101019999',
            'warga_kelurahan' => '1',
        ])->assertSessionHasErrors('nik_pemohon');

        $this->assertDatabaseCount('permohonan_layanan', 1);
    }

    public function test_application_number_is_required_and_unknown_numbers_reveal_no_request_data(): void
    {
        $this->from(route('public.layanan.status'))
            ->post(route('public.layanan.status.check'), ['nomor_permohonan' => ''])
            ->assertRedirect(route('public.layanan.status'))
            ->assertSessionHasErrors('nomor_permohonan');

        $this->from(route('public.layanan.status'))
            ->post(route('public.layanan.status.check'), ['nomor_permohonan' => 'BSS-202610-XXXXXXXX'])
            ->assertRedirect(route('public.layanan.status'))
            ->assertSessionHasErrors('nomor_permohonan');

        $this->get(route('public.layanan.status'))
            ->assertOk()
            ->assertDontSee('1234567890123456');
    }

    /**
     * @return array<string, mixed>
     */
    private function validApplication(bool $forBusiness = false): array
    {
        $application = [
            'nama_pemohon' => 'Warga Bongki',
            'nik_pemohon' => '1234567890123456',
            'nomor_telepon' => '081234567890',
            'alamat_pemohon' => 'Lingkungan Benteng, Kelurahan Bongki',
            'uraian_permohonan' => 'Permohonan untuk keperluan administrasi.',
            'dokumen' => [
                'identity' => UploadedFile::fake()->image('ktp.jpg'),
                'family_card' => UploadedFile::fake()->image('kk.jpg'),
                'supporting' => UploadedFile::fake()->image('pengantar.jpg'),
            ],
            'persetujuan_data' => '1',
        ];

        if ($forBusiness) {
            $application['warga_kelurahan'] = '0';
            $application['tempat_lahir'] = 'Sinjai';
            $application['tanggal_lahir'] = '1990-01-02';
            $application['jenis_kelamin'] = 'Perempuan';
            $application['pekerjaan'] = 'Wiraswasta';
            $application['email'] = 'pemohon@example.com';
            $application['nama_usaha'] = 'Usaha Warga';
            $application['jenis_usaha'] = 'Warung';
            $application['alamat_usaha'] = 'Lingkungan Benteng';
            $application['lama_usaha'] = '2 tahun';
            $application['dokumen']['business_location'] = UploadedFile::fake()->image('tempat-usaha.jpg');
        }

        return $application;
    }

    private function createPenduduk(string $nik): Penduduk
    {
        $wilayah = Wilayah::query()->create([
            'kode_wilayah' => 'BKG-001',
            'lingkungan' => 'Benteng',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::query()->create([
            'no_kk' => '7307010101010001',
            'nama_kepala_keluarga' => 'Kepala Uji',
            'alamat_lengkap' => 'Jalan Uji',
            'wilayah_id' => $wilayah->id,
            'jumlah_anggota' => 1,
            'status_aktif' => true,
        ]);

        return Penduduk::query()->create([
            'keluarga_id' => $keluarga->id,
            'nik' => $nik,
            'nama_lengkap' => 'Warga Uji',
            'hubungan_keluarga' => 'Kepala Keluarga',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Sinjai',
            'tanggal_lahir' => '1990-01-02',
            'agama' => 'Islam',
            'pekerjaan_utama' => 'Wiraswasta',
            'status_aktif' => true,
        ]);
    }
}
