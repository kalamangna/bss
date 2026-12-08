<?php

namespace Tests\Feature;

use App\Models\EkonomiKeluarga;
use App\Models\JenisBantuan;
use App\Models\Keluarga;
use App\Models\KesehatanKeluarga;
use App\Models\KesehatanPenduduk;
use App\Models\PenerimaBantuan;
use App\Models\Penduduk;
use App\Models\Role;
use App\Models\Rumah;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PendudukCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_penduduk_profile_exposes_age_and_age_category(): void
    {
        $penduduk = new Penduduk(['tanggal_lahir' => now()->subYears(2)->subMonths(3)->toDateString()]);

        $this->assertSame('Balita', $penduduk->kategoriUsia());
        $this->assertSame('2 tahun 3 bulan', $penduduk->usiaLabel());
    }

    private function keluarga(): Keluarga
    {
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-001',
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);

        return Keluarga::create([
            'no_kk' => '7307010101010001',
            'nama_kepala_keluarga' => 'Kepala Keluarga',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
    }

    private function admin(): User
    {
        $role = Role::create(['name' => 'ADMIN']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_penduduk_index_and_create_are_separate_pages(): void
    {
        $user = $this->admin();

        $this->actingAs($user)
            ->get('/penduduk')
            ->assertOk()
            ->assertSee('Daftar penduduk')
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="penduduk-page', false);

        $this->actingAs($user)
            ->get('/penduduk/create')
            ->assertOk()
            ->assertSee('Tambah penduduk')
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="penduduk-page', false);
    }

    public function test_map_page_exposes_filters_and_masks_sensitive_family_number_for_non_admin(): void
    {
        $role = Role::create(['name' => 'PETUGAS']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $keluarga = $this->keluarga();
        $penduduk = Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7307010101010005',
            'nama_lengkap' => 'Penduduk Peta',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);
        $rumah = Rumah::create(['latitude' => -5.1242, 'longitude' => 120.2536]);
        $keluarga->rumah()->attach($rumah);

        $this->actingAs($user)
            ->get('/peta-penduduk')
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="penduduk-page resident-map-page', false)
            ->assertSee('penduduk-layout', false)
            ->assertSee('RW')
            ->assertSee('RT')
            ->assertSee('Status lokasi')
            ->assertSee('Bayi/Balita')
            ->assertSee('Penduduk Peta')
            ->assertSee('7307********0001')
            ->assertDontSee('7307010101010001');

        $this->actingAs($user)
            ->get('/peta-penduduk/'.$penduduk->id.'/profil')
            ->assertOk()
            ->assertSee('Profil Penduduk')
            ->assertSee('7307********0001')
            ->assertDontSee('7307010101010001');
    }

    public function test_admin_map_page_can_search_full_family_number_and_open_map_profile(): void
    {
        $user = $this->admin();
        $keluarga = $this->keluarga();
        $rumah = Rumah::create(['latitude' => -5.1242, 'longitude' => 120.2536]);
        $rumahLain = Rumah::create(['latitude' => -5.1243, 'longitude' => 120.2537]);
        $keluarga->rumah()->attach([$rumah->id, $rumahLain->id]);
        $penduduk = Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7307010101010005',
            'nama_lengkap' => 'Penduduk Profil Peta',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);
        $escapedProfileUrl = str_replace('/', '\\/', route('penduduk.map-profile', $penduduk));
        $escapedHouseUrl = str_replace('/', '\\/', route('rumah.show', $rumah));
        $escapedSecondHouseUrl = str_replace('/', '\\/', route('rumah.show', $rumahLain));

        $this->actingAs($user)
            ->get('/peta-penduduk')
            ->assertOk()
            ->assertSee('7307010101010001')
            ->assertSee($escapedProfileUrl, false)
            ->assertSee($escapedHouseUrl, false)
            ->assertSee($escapedSecondHouseUrl, false)
            ->assertSee('id="resident-map-drilldown"', false)
            ->assertSee('Pilih salah satu Lingkungan pada peta.')
            ->assertSee(".replace(/^./u, (character) => character.toLocaleUpperCase('id-ID'))", false)
            ->assertSee('Lingkungan ${escapeHtml(formatEnvironment(properties.environment))}', false)
            ->assertSee('RW ${escapeHtml(properties.rw)} / RT ${escapeHtml(properties.rt)}', false)
            ->assertDontSee('Peta referensi wilayah Kelurahan Bongki')
            ->assertDontSee('reference-map-pdf')
            ->assertSee('value="satellite"', false)
            ->assertSee('maxNativeZoom: 19')
            ->assertSee('World_Imagery');
    }

    public function test_penduduk_index_can_search_by_name_nik_or_no_kk(): void
    {
        $user = $this->admin();
        $keluarga = $this->keluarga();
        $penduduk = Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7307010101010005',
            'nama_lengkap' => 'Penduduk Pencarian',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);

        foreach (['Penduduk Pencarian', '7307010101010005', '7307010101010001'] as $search) {
            $this->actingAs($user)
                ->get('/penduduk?search='.urlencode($search))
                ->assertOk()
                ->assertSee('Penduduk Pencarian')
                ->assertSee('Cari penduduk')
                ->assertSee('Nama, NIK, atau No. KK');
        }

        $this->assertNotNull($penduduk->id);
    }

    public function test_admin_can_open_penduduk_edit_page(): void
    {
        $user = $this->admin();
        $keluarga = $this->keluarga();
        $penduduk = Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7307010101010005',
            'nama_lengkap' => 'Penduduk Edit',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->get('/penduduk/'.$penduduk->id.'/edit')
            ->assertOk()
            ->assertSee('Edit penduduk');
    }

    public function test_index_repairs_missing_head_of_household_record_for_legacy_family_data(): void
    {
        $user = $this->admin();

        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-010',
            'lingkungan' => 'Bongki',
            'rw' => '010',
            'rt' => '010',
            'status_aktif' => true,
        ]);

        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010010',
            'nik_kepala_keluarga' => '7301010101010010',
            'nama_kepala_keluarga' => 'Kepala Lama',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);

        Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7301010101010011',
            'nama_lengkap' => 'Istri',
            'hubungan_keluarga' => 'Istri',
            'status_aktif' => true,
        ]);

        Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7301010101010012',
            'nama_lengkap' => 'Anak 1',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);

        Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7301010101010013',
            'nama_lengkap' => 'Anak 2',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->get('/penduduk')
            ->assertOk()
            ->assertSee('Kepala Lama')
            ->assertSee('4 penduduk terdaftar');

        $this->assertDatabaseHas('penduduk', [
            'keluarga_id' => $keluarga->id,
            'nik' => '7301010101010010',
            'nama_lengkap' => 'Kepala Lama',
            'hubungan_keluarga' => 'Kepala Keluarga',
        ]);
    }

    public function test_admin_can_update_penduduk(): void
    {
        $user = $this->admin();
        $keluarga = $this->keluarga();
        $penduduk = Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7307010101010001',
            'nama_lengkap' => 'Nama Lama',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->put('/penduduk/'.$penduduk->id, [
                'keluarga_id' => $keluarga->id,
                'nik' => '7307010101010001',
                'nama_lengkap' => 'Nama Baru',
                'hubungan_keluarga' => 'Kepala Keluarga',
                'tanggal_lahir' => '1990-01-01',
                'status_aktif' => true,
            ])
            ->assertRedirect('/penduduk');

        $this->assertDatabaseHas('penduduk', [
            'id' => $penduduk->id,
            'nama_lengkap' => 'Nama Baru',
            'hubungan_keluarga' => 'Kepala Keluarga',
        ]);
    }

    public function test_admin_can_delete_penduduk_without_history(): void
    {
        $user = $this->admin();
        $keluarga = $this->keluarga();
        $penduduk = Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7307010101010002',
            'nama_lengkap' => 'Penduduk Hapus',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->delete('/penduduk/'.$penduduk->id)
            ->assertRedirect('/penduduk');

        $this->assertDatabaseMissing('penduduk', ['id' => $penduduk->id]);
    }

    public function test_penduduk_with_health_history_cannot_be_deleted(): void
    {
        $user = $this->admin();
        $keluarga = $this->keluarga();
        $penduduk = Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7307010101010003',
            'nama_lengkap' => 'Penduduk Berhistori',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);
        KesehatanPenduduk::create(['penduduk_id' => $penduduk->id]);

        $this->actingAs($user)
            ->delete('/penduduk/'.$penduduk->id)
            ->assertRedirect()
            ->assertSessionHasErrors('penduduk');

        $this->assertDatabaseHas('penduduk', ['id' => $penduduk->id]);
    }

    public function test_detail_and_edit_pages_show_family_social_and_health_cards(): void
    {
        $user = $this->admin();
        $keluarga = $this->keluarga();
        $penduduk = Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7307010101010004',
            'nama_lengkap' => 'Penduduk Kartu',
            'hubungan_keluarga' => 'Kepala Keluarga',
            'status_aktif' => true,
        ]);

        $keluarga->update([
            'alamat_lengkap' => 'Jl. Bongki No. 25',
            'wilayah_id' => $keluarga->wilayah_id,
        ]);

        EkonomiKeluarga::create([
            'keluarga_id' => $keluarga->id,
            'penghasilan_keluarga' => 2500000,
            'penghasilan_tetap' => true,
            'memiliki_usaha' => true,
            'jenis_usaha' => 'Warung',
            'memiliki_aset' => true,
        ]);

        $jenisBantuan = JenisBantuan::create([
            'nama_bantuan' => 'PKH',
            'sumber_bantuan' => 'Pemerintah',
            'status_aktif' => true,
        ]);

        PenerimaBantuan::create([
            'keluarga_id' => $keluarga->id,
            'jenis_bantuan_id' => $jenisBantuan->id,
            'status' => 'AKTIF',
            'tanggal_mulai' => '2026-01-01',
        ]);

        KesehatanKeluarga::create([
            'keluarga_id' => $keluarga->id,
            'ada_bayi_balita' => true,
            'terdata_posyandu' => true,
            'rutin_posyandu' => true,
            'ada_ibu_hamil' => false,
            'butuh_pendampingan' => false,
            'ada_lansia' => true,
            'kondisi_lansia' => 'Sehat',
        ]);

        $this->actingAs($user)
            ->get('/penduduk/'.$penduduk->id)
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="penduduk-page', false)
            ->assertSee('Kondisi Keluarga')
            ->assertSee('Sosial')
            ->assertSee('Kesehatan');

        $this->actingAs($user)
            ->get('/penduduk/'.$penduduk->id.'/edit')
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="penduduk-page', false)
            ->assertSee('Kondisi Keluarga')
            ->assertSee('Sosial')
            ->assertSee('Kesehatan');
    }
}
