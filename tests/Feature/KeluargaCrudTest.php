<?php

namespace Tests\Feature;

use App\Models\Keluarga;
use App\Models\DesilDtsn;
use App\Models\EkonomiKeluarga;
use App\Models\Penduduk;
use App\Models\Role;
use App\Models\Rumah;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeluargaCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_keluarga_index_and_create_are_separate_pages(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-010',
            'lingkungan' => 'Bongki',
            'rw' => '010',
            'rt' => '010',
            'status_aktif' => true,
        ]);

        Keluarga::create([
            'no_kk' => '7307010101010010',
            'nama_kepala_keluarga' => 'Kepala Uji',
            'wilayah_id' => $wilayah->id,
            'jumlah_anggota' => 2,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->get('/keluarga')
            ->assertOk()
            ->assertSee('Daftar keluarga')
            ->assertSee('class="family-page', false)
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('id="bss-sidebar-toggle"', false)
            ->assertSee('id="bss-theme-toggle"', false)
            ->assertSee('body.dark-mode main button', false)
            ->assertSee('background-color: #a85b32 !important', false)
            ->assertSee('background-color: #123c35 !important', false)
            ->assertSee('#bss-topbar .topbar-search', false)
            ->assertSee('0 4px 9px rgba(67, 48, 31, 0.12)', false)
            ->assertSee('/keluarga/create');

        $this->actingAs($user)
            ->get('/keluarga/create')
            ->assertOk()
            ->assertSee('Tambah keluarga')
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('Nomor KK');
    }

    public function test_creating_family_auto_creates_head_of_household_as_penduduk(): void
    {
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-050',
            'lingkungan' => 'Bongki',
            'rw' => '005',
            'rt' => '005',
            'status_aktif' => true,
        ]);

        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010050',
            'nik_kepala_keluarga' => '7301010101010050',
            'nama_kepala_keluarga' => 'Kepala Keluarga Baru',
            'wilayah_id' => $wilayah->id,
            'jumlah_anggota' => 1,
            'status_aktif' => true,
        ]);

        $this->assertDatabaseHas('penduduk', [
            'keluarga_id' => $keluarga->id,
            'nik' => '7301010101010050',
            'nama_lengkap' => 'Kepala Keluarga Baru',
            'hubungan_keluarga' => 'Kepala Keluarga',
        ]);

        $this->assertSame(1, Penduduk::query()->where('keluarga_id', $keluarga->id)->count());
    }

    public function test_keluarga_index_supports_search_and_wilayah_filters(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $wilayahA = Wilayah::create([
            'kode_wilayah' => 'BKG-100',
            'lingkungan' => 'Lingkungan A',
            'rw' => '001',
            'rt' => '002',
            'status_aktif' => true,
        ]);
        $wilayahB = Wilayah::create([
            'kode_wilayah' => 'BKG-200',
            'lingkungan' => 'Lingkungan B',
            'rw' => '002',
            'rt' => '003',
            'status_aktif' => true,
        ]);

        Keluarga::create([
            'no_kk' => '7307010101010100',
            'nama_kepala_keluarga' => 'Ahmad',
            'nik_kepala_keluarga' => '7301010101010001',
            'wilayah_id' => $wilayahA->id,
            'jumlah_anggota' => 3,
            'status_aktif' => true,
        ]);

        Keluarga::create([
            'no_kk' => '7307010101010200',
            'nama_kepala_keluarga' => 'Budi',
            'nik_kepala_keluarga' => '7301010101010002',
            'wilayah_id' => $wilayahB->id,
            'jumlah_anggota' => 2,
            'status_aktif' => false,
        ]);

        $response = $this->actingAs($user)
            ->get('/keluarga?search=Ahmad&lingkungan=Lingkungan%20A&rw=001&rt=002&status=aktif');

        $response->assertOk()
            ->assertSee('Ahmad')
            ->assertDontSee('Budi');
    }

    public function test_admin_can_open_edit_family_page(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-001',
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010001',
            'nama_kepala_keluarga' => 'Kepala Lama',
            'wilayah_id' => $wilayah->id,
            'jumlah_anggota' => 2,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->get('/keluarga/'.$keluarga->id.'/edit')
            ->assertOk()
            ->assertSee('Edit keluarga')
            ->assertSee('Kepala Lama');
    }

    public function test_keluarga_index_uses_live_penduduk_count(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-003',
            'lingkungan' => 'Bongki',
            'rw' => '003',
            'rt' => '003',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010003',
            'nama_kepala_keluarga' => 'Kepala Baru',
            'wilayah_id' => $wilayah->id,
            'jumlah_anggota' => 0,
            'status_aktif' => true,
        ]);

        $keluarga->penduduk()->createMany([
            ['nik' => '7301010101010003', 'nama_lengkap' => 'Istri', 'hubungan_keluarga' => 'Istri', 'status_aktif' => true],
            ['nik' => '7301010101010004', 'nama_lengkap' => 'Anak 1', 'hubungan_keluarga' => 'Anak', 'status_aktif' => true],
            ['nik' => '7301010101010005', 'nama_lengkap' => 'Anak 2', 'hubungan_keluarga' => 'Anak', 'status_aktif' => true],
        ]);

        $this->actingAs($user)
            ->get('/keluarga')
            ->assertOk()
            ->assertSee('3');
    }

    public function test_keluarga_detail_shows_live_member_count(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-004',
            'lingkungan' => 'Bongki',
            'rw' => '004',
            'rt' => '004',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010004',
            'nama_kepala_keluarga' => 'Kepala Detail',
            'nik_kepala_keluarga' => '7301010101010009',
            'wilayah_id' => $wilayah->id,
            'jumlah_anggota' => 0,
            'status_aktif' => true,
        ]);

        $keluarga->penduduk()->createMany([
            ['nik' => '7301010101010010', 'nama_lengkap' => 'Istri Detail', 'hubungan_keluarga' => 'Istri', 'status_aktif' => true],
            ['nik' => '7301010101010011', 'nama_lengkap' => 'Anak 1 Detail', 'hubungan_keluarga' => 'Anak', 'status_aktif' => true],
            ['nik' => '7301010101010012', 'nama_lengkap' => 'Anak 2 Detail', 'hubungan_keluarga' => 'Anak', 'status_aktif' => true],
        ]);

        $this->actingAs($user)
            ->get('/keluarga/'.$keluarga->id)
            ->assertOk()
            ->assertSee('class="detail-family-shell family-detail-page', false)
            ->assertSee('class="family-detail-header', false)
            ->assertSee('4');
    }

    public function test_delete_family_archives_it_without_breaking_related_data(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-DELETE',
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010700',
            'nama_kepala_keluarga' => 'Keluarga Arsip',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
        EkonomiKeluarga::create(['keluarga_id' => $keluarga->id]);

        $this->actingAs($user)
            ->delete('/keluarga/'.$keluarga->id)
            ->assertRedirect('/keluarga')
            ->assertSessionHas('success', 'Data keluarga berhasil dinonaktifkan.');

        $this->assertDatabaseHas('keluarga', ['id' => $keluarga->id, 'status_aktif' => false]);
        $this->assertDatabaseHas('ekonomi_keluarga', ['keluarga_id' => $keluarga->id]);
    }

    public function test_inactive_family_can_be_deleted_with_related_data(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-PERMANENT',
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010800',
            'nama_kepala_keluarga' => 'Keluarga Nonaktif',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => false,
        ]);
        EkonomiKeluarga::create(['keluarga_id' => $keluarga->id]);

        $this->actingAs($user)
            ->delete('/keluarga/'.$keluarga->id)
            ->assertRedirect('/keluarga')
            ->assertSessionHas('success', 'Data keluarga berhasil dihapus permanen.');

        $this->assertDatabaseMissing('keluarga', ['id' => $keluarga->id]);
        $this->assertDatabaseMissing('ekonomi_keluarga', ['keluarga_id' => $keluarga->id]);
    }

    public function test_resident_deletion_is_rejected_when_family_is_active(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-ACTIVE',
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010900',
            'nama_kepala_keluarga' => 'Keluarga Aktif',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
        $penduduk = $keluarga->penduduk()->create([
            'nik' => '7301010101010900',
            'nama_lengkap' => 'Penduduk Aktif',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);

        $this->from('/penduduk')
            ->actingAs($user)
            ->delete('/penduduk/'.$penduduk->id)
            ->assertRedirect('/penduduk')
            ->assertSessionHasErrors('penduduk');

        $this->assertDatabaseHas('penduduk', ['id' => $penduduk->id]);
    }

    public function test_resident_can_be_deleted_when_family_is_inactive(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-INACTIVE-RESIDENT',
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101011000',
            'nama_kepala_keluarga' => 'Keluarga Tidak Aktif',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => false,
        ]);
        $penduduk = $keluarga->penduduk()->create([
            'nik' => '7301010101011000',
            'nama_lengkap' => 'Penduduk Arsip',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => false,
        ]);

        $this->actingAs($user)
            ->delete('/penduduk/'.$penduduk->id)
            ->assertRedirect('/penduduk')
            ->assertSessionHas('success', 'Data penduduk berhasil dihapus.');

        $this->assertDatabaseMissing('penduduk', ['id' => $penduduk->id]);
    }

    public function test_family_can_store_quarterly_dtsn_desil_history(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-DESIL',
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010999',
            'nama_kepala_keluarga' => 'Keluarga Desil',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)->post('/keluarga/'.$keluarga->id.'/desil-dtsn', [
            'master_desil_dtsn_id' => DesilDtsn::where('nilai', 2)->value('id'),
            'tahun' => 2026,
            'triwulan' => 3,
            'sumber_data' => 'SIKS-NG',
            'tanggal_ditetapkan' => '2026-09-20',
        ])->assertRedirect('/keluarga/'.$keluarga->id);

        $this->actingAs($user)->post('/keluarga/'.$keluarga->id.'/desil-dtsn', [
            'master_desil_dtsn_id' => DesilDtsn::where('nilai', 3)->value('id'),
            'tahun' => 2027,
            'triwulan' => 1,
            'sumber_data' => 'SIKS-NG',
        ])->assertRedirect('/keluarga/'.$keluarga->id);

        $this->assertDatabaseHas('keluarga_desil_dtsn', ['keluarga_id' => $keluarga->id, 'tahun' => 2026, 'triwulan' => 3]);
        $this->assertDatabaseHas('keluarga_desil_dtsn', ['keluarga_id' => $keluarga->id, 'tahun' => 2027, 'triwulan' => 1]);
        $this->assertSame(2, $keluarga->desilDtsn()->count());
    }

    public function test_dtsn_index_is_a_dedicated_periodic_family_view(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-DTSN',
            'lingkungan' => 'Bongki',
            'rw' => '002',
            'rt' => '002',
            'status_aktif' => true,
        ]);
        Keluarga::create([
            'no_kk' => '7307010101010888',
            'nama_kepala_keluarga' => 'Keluarga DTSN',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->get('/desil-dtsn')
            ->assertOk()
            ->assertSee('Desil DTSN')
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="desil-page', false)
            ->assertSee('class="desil-index-card desil-filter-card', false)
            ->assertSee('class="desil-filter-form', false)
            ->assertSee('class="desil-filter-control', false)
            ->assertSee('.desil-filter-card .desil-filter-form', false)
            ->assertSee('background: rgba(255, 252, 247, 0.72) !important', false)
            ->assertSee('TW.III 2026')
            ->assertSee('Belum ditetapkan')
            ->assertSee('Distribusi keluarga');
    }

    public function test_dtsn_has_a_separate_family_detail_page(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-DTSN-DETAIL',
            'lingkungan' => 'Bongki',
            'rw' => '003',
            'rt' => '003',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010777',
            'nama_kepala_keluarga' => 'Detail Desil',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->get('/desil-dtsn/keluarga/'.$keluarga->id)
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="desil-page', false)
            ->assertSee('Detail Desil Keluarga')
            ->assertSee('Tetapkan desil untuk periode baru')
            ->assertSee('Detail keluarga');

        $this->actingAs($user)->post('/keluarga/'.$keluarga->id.'/desil-dtsn', [
            'context' => 'desil',
            'master_desil_dtsn_id' => DesilDtsn::where('nilai', 2)->value('id'),
            'tahun' => 2026,
            'triwulan' => 3,
            'sumber_data' => 'SIKS-NG',
        ])->assertRedirect('/desil-dtsn/keluarga/'.$keluarga->id);
    }

    public function test_family_desil_for_existing_period_can_be_corrected(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-DTSN-CORRECTION',
            'lingkungan' => 'Bongki',
            'rw' => '004',
            'rt' => '004',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010666',
            'nama_kepala_keluarga' => 'Koreksi Desil',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)->post('/keluarga/'.$keluarga->id.'/desil-dtsn', [
            'master_desil_dtsn_id' => DesilDtsn::where('nilai', 3)->value('id'),
            'tahun' => 2026,
            'triwulan' => 3,
            'sumber_data' => 'siks.kemensos.go.id',
        ]);

        $this->actingAs($user)->post('/keluarga/'.$keluarga->id.'/desil-dtsn', [
            'master_desil_dtsn_id' => DesilDtsn::where('nilai', 5)->value('id'),
            'tahun' => 2026,
            'triwulan' => 3,
            'sumber_data' => 'siks.kemensos.go.id',
        ])->assertRedirect('/keluarga/'.$keluarga->id);

        $this->assertDatabaseHas('keluarga_desil_dtsn', [
            'keluarga_id' => $keluarga->id,
            'tahun' => 2026,
            'triwulan' => 3,
            'master_desil_dtsn_id' => DesilDtsn::where('nilai', 5)->value('id'),
        ]);
        $this->assertSame(1, $keluarga->desilDtsn()->count());
    }

    public function test_keluarga_detail_shows_connected_master_house_details(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-007',
            'lingkungan' => 'Bongki',
            'rw' => '007',
            'rt' => '007',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010007',
            'nama_kepala_keluarga' => 'Kepala Rumah',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
        $rumah = Rumah::create([
            'status_kepemilikan' => 'Milik sendiri',
            'kondisi_umum' => 'Baik',
            'jenis_lantai' => 'Keramik',
            'jenis_atap' => 'Genteng',
            'sumber_air' => 'PDAM',
            'memiliki_toilet' => true,
        ]);
        $keluarga->rumah()->attach($rumah);

        $this->actingAs($user)
            ->get('/keluarga/'.$keluarga->id)
            ->assertOk()
            ->assertSee('Detail Rumah Keluarga')
            ->assertSee('Milik sendiri')
            ->assertSee('Keramik / Genteng')
            ->assertSee('PDAM')
            ->assertSee('Detail Rumah Keluarga')
            ->assertSee('Lokasi rumah')
            ->assertSee('Foto rumah')
            ->assertSee('grid grid-cols-1 gap-5', false)
            ->assertSee('master-house-card', false)
            ->assertSee('master-house-photo-card', false)
            ->assertSee('family-house-photo-lightbox', false)
            ->assertSee('family-house-photo-close', false)
            ->assertDontSee('Lihat detail');
    }

    public function test_keluarga_detail_calculates_baby_and_toddler_count_from_family_birth_year(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-006',
            'lingkungan' => 'Bongki',
            'rw' => '006',
            'rt' => '006',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010006',
            'nik_kepala_keluarga' => '7301010101010015',
            'nama_kepala_keluarga' => 'Kepala Bayi',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);

        $keluarga->penduduk()->createMany([
            ['nik' => '7301010101010016', 'nama_lengkap' => 'Anak Bayi', 'hubungan_keluarga' => 'Anak', 'tanggal_lahir' => now()->subYears(2)->toDateString(), 'status_aktif' => true],
            ['nik' => '7301010101010017', 'nama_lengkap' => 'Anak Besar', 'hubungan_keluarga' => 'Anak', 'tanggal_lahir' => now()->subYears(8)->toDateString(), 'status_aktif' => true],
            ['nik' => '7301010101010018', 'nama_lengkap' => 'Istri', 'hubungan_keluarga' => 'Istri', 'tanggal_lahir' => now()->subYears(30)->toDateString(), 'status_aktif' => true],
        ]);

        $this->actingAs($user)
            ->get('/keluarga/'.$keluarga->id)
            ->assertOk()
            ->assertSee('Ada bayi / balita')
            ->assertSee('1');
    }

    public function test_keluarga_detail_calculates_elderly_count_from_family_birth_year(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-007',
            'lingkungan' => 'Bongki',
            'rw' => '007',
            'rt' => '007',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010007',
            'nik_kepala_keluarga' => '7301010101010020',
            'nama_kepala_keluarga' => 'Kepala Lansia',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);

        $keluarga->penduduk()->createMany([
            ['nik' => '7301010101010021', 'nama_lengkap' => 'Orang Tua', 'hubungan_keluarga' => 'Orang Tua', 'tanggal_lahir' => now()->subYears(65)->toDateString(), 'status_aktif' => true],
            ['nik' => '7301010101010022', 'nama_lengkap' => 'Anak Muda', 'hubungan_keluarga' => 'Anak', 'tanggal_lahir' => now()->subYears(18)->toDateString(), 'status_aktif' => true],
        ]);

        $this->actingAs($user)
            ->get('/keluarga/'.$keluarga->id)
            ->assertOk()
            ->assertSee('Ada lansia')
            ->assertSee('1');
    }

    public function test_admin_can_update_keluarga(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-001',
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010001',
            'nama_kepala_keluarga' => 'Kepala Lama',
            'wilayah_id' => $wilayah->id,
            'jumlah_anggota' => 2,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->put('/keluarga/'.$keluarga->id, [
                'no_kk' => '7307010101010001',
                'nama_kepala_keluarga' => 'Kepala Baru',
                'wilayah_id' => $wilayah->id,
                'jumlah_anggota' => 3,
                'alamat_lengkap' => 'Jalan Bongki',
                'status_aktif' => true,
            ])
            ->assertRedirect('/keluarga');

        $this->assertDatabaseHas('keluarga', [
            'id' => $keluarga->id,
            'nama_kepala_keluarga' => 'Kepala Baru',
            'jumlah_anggota' => 3,
        ]);
    }

    public function test_admin_can_delete_keluarga_without_dependents(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-002',
            'lingkungan' => 'Bongki Selatan',
            'rw' => '002',
            'rt' => '002',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7307010101010002',
            'nama_kepala_keluarga' => 'Kepala Hapus',
            'wilayah_id' => $wilayah->id,
            'jumlah_anggota' => 1,
            'status_aktif' => false,
        ]);

        $this->actingAs($user)
            ->delete('/keluarga/'.$keluarga->id)
            ->assertRedirect('/keluarga');

        $this->assertDatabaseMissing('keluarga', ['id' => $keluarga->id]);
    }
}
