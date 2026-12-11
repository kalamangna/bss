<?php

namespace Tests\Feature;

use App\Models\Keluarga;
use App\Models\KesehatanPenduduk;
use App\Models\Penduduk;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KesehatanPendudukPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_history_list_is_first_and_add_form_is_hidden_by_default(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/kesehatan-penduduk')->assertOk();
        $response->assertSee('Daftar riwayat kesehatan')
            ->assertSee('health-layout', false)
            ->assertSee('health-page', false)
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('Tambah riwayat kesehatan')
            ->assertSee('id="toggle-health-history-form"', false)
            ->assertSee('id="health-history-form-card" class="hidden', false)
            ->assertSee('id="health-history-search-form"', false)
            ->assertSee('Cari riwayat kesehatan')
            ->assertSee('health-history-reset inline-flex', false)
            ->assertSee('bg-white px-4 text-sm font-semibold text-[#17365d]', false)
            ->assertSee('health-history-search-label', false)
            ->assertSee('text-center">Penduduk</th>', false);
        $response->assertSee('data-health-resident-selector', false)
            ->assertSee('data-health-category-form', false)
            ->assertSee('data-health-category', false)
            ->assertSee('data-health-section="pregnancy"', false)
            ->assertSee('data-health-section="baby"', false);
        $response->assertViewHas('selectedPenduduk', null);

        $content = $response->getContent();
        $this->assertSame(1, substr_count($content, 'id="health-history-search-form"'));
        $this->assertLessThan(strpos($content, '>NIK</th>'), strpos($content, '>No.</th>'));
        $this->assertLessThan(strpos($content, '>Penduduk</th>'), strpos($content, '>NIK</th>'));
        $this->assertLessThan(
            strpos($content, 'id="health-history-form-card"'),
            strpos($content, 'id="health-history-list-card"'),
        );
    }

    public function test_health_history_can_be_searched_by_resident_name_or_nik(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $firstResident = $this->createFamilyHead('7307010101010001', '7371100312900001', 'Nur Rahmat');
        $firstHistory = KesehatanPenduduk::create([
            'penduduk_id' => $firstResident->id,
            'status_kesehatan' => 'Sehat',
        ]);
        $secondResident = $this->createFamilyHead('7307010101010002', '7371100312900002', 'Siti Aminah');
        $secondHistory = KesehatanPenduduk::create([
            'penduduk_id' => $secondResident->id,
            'status_kesehatan' => 'Perlu tindak lanjut',
        ]);

        foreach (['Nur Rahmat', '0312900001'] as $search) {
            $this->actingAs($user)
                ->get('/kesehatan-penduduk?search='.urlencode($search))
                ->assertOk()
                ->assertViewHas('search', $search)
                ->assertViewHas('kesehatan', function ($histories) use ($firstHistory, $secondHistory): bool {
                    return $histories->pluck('id')->all() === [$firstHistory->id]
                        && ! $histories->pluck('id')->contains($secondHistory->id);
                });
        }
    }

    public function test_add_form_resident_autocomplete_searches_name_and_nik_with_limited_results(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'domain.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);

        $target = $this->createFamilyHead('7307010101010020', '7371100312900020', 'Penduduk Target Autocomplete');
        $this->createFamilyHead('7307010101010021', '7371100312900021', 'Penduduk Kedua Autocomplete');

        for ($index = 0; $index < 22; $index++) {
            $sequence = 30 + $index;
            $this->createFamilyHead(
                '730701010101'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT),
                '737110031290'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT),
                'Penduduk Batch '.$sequence,
            );
        }

        $inactiveResident = $this->createFamilyHead('7307010101010099', '7371100312900099', 'Penduduk Tidak Aktif');
        $inactiveResident->update(['status_aktif' => false]);

        $this->actingAs($user)
            ->getJson('/kesehatan-penduduk/cari-penduduk?q=Target%20Autocomplete')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $target->id)
            ->assertJsonPath('data.0.name', 'Penduduk Target Autocomplete')
            ->assertJsonPath('data.0.nik', '7371100312900020')
            ->assertJsonPath('data.0.label', fn ($label) => str_contains($label, 'KK 7307010101010020') && str_contains($label, 'Bongki, RW 001, RT 001'));

        $this->getJson('/kesehatan-penduduk/cari-penduduk?q=0312900020')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $target->id);

        $this->getJson('/kesehatan-penduduk/cari-penduduk?q=P')
            ->assertOk()
            ->assertExactJson(['data' => []]);

        $this->getJson('/kesehatan-penduduk/cari-penduduk?q=Penduduk')
            ->assertOk()
            ->assertJsonCount(20, 'data')
            ->assertJsonMissing(['name' => 'Penduduk Tidak Aktif']);
    }

    public function test_duplicate_family_baby_followups_are_listed_once_without_deleting_history(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $resident = $this->createFamilyHead('7307010101010003', '7371100312900003', 'Bayi Sehat');
        $familyFollowup = [
            'penduduk_id' => $resident->id,
            'kategori_khusus' => 'BAYI_BALITA',
            'keterangan' => 'Tindak lanjut dari profil kesehatan keluarga.',
        ];
        KesehatanPenduduk::create($familyFollowup);
        KesehatanPenduduk::create($familyFollowup);
        $manualHistory = KesehatanPenduduk::create([
            'penduduk_id' => $resident->id,
            'kategori_khusus' => 'BAYI_BALITA',
            'status_kesehatan' => 'Pemantauan rutin',
        ]);
        $secondManualHistory = KesehatanPenduduk::create([
            'penduduk_id' => $resident->id,
            'kategori_khusus' => 'BAYI_BALITA',
            'status_kesehatan' => 'Kontrol lanjutan',
        ]);
        $automaticOnlyResident = $this->createFamilyHead('7307010101010012', '7371100312900012', 'Bayi Otomatis');
        KesehatanPenduduk::create([
            'penduduk_id' => $automaticOnlyResident->id,
            'kategori_khusus' => 'BAYI_BALITA',
            'keterangan' => 'Tindak lanjut dari profil kesehatan keluarga.',
        ]);
        KesehatanPenduduk::create([
            'penduduk_id' => $automaticOnlyResident->id,
            'kategori_khusus' => 'BAYI_BALITA',
            'keterangan' => 'Tindak lanjut dari profil kesehatan keluarga.',
        ]);

        $this->actingAs($user)
            ->get('/kesehatan-penduduk')
            ->assertOk()
            ->assertViewHas('kesehatan', function ($histories) use ($resident, $manualHistory, $secondManualHistory, $automaticOnlyResident): bool {
                return $histories->count() === 3
                    && $histories->where('penduduk_id', $resident->id)->count() === 2
                    && $histories->contains('id', $manualHistory->id)
                    && $histories->contains('id', $secondManualHistory->id)
                    && $histories->where('penduduk_id', $automaticOnlyResident->id)->count() === 1
                    && $histories->where('penduduk_id', $automaticOnlyResident->id)->first()->keterangan === 'Tindak lanjut dari profil kesehatan keluarga.';
            });

        $this->assertSame(4, KesehatanPenduduk::query()->where('penduduk_id', $resident->id)->count());
        $this->assertSame(2, KesehatanPenduduk::query()->where('penduduk_id', $automaticOnlyResident->id)->count());
    }

    public function test_authorized_user_can_edit_health_history_from_its_detail_page(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'domain.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);
        $resident = $this->createFamilyHead('7307010101010004', '7371100312900004', 'Siti Sehat');
        $history = KesehatanPenduduk::create([
            'penduduk_id' => $resident->id,
            'status_kesehatan' => 'Sehat',
            'kategori_khusus' => 'PEMANTAUAN',
            'indikasi_stunting' => false,
        ]);

        $this->actingAs($user)
            ->get('/kesehatan-penduduk/'.$history->id.'?search=Siti')
            ->assertOk()
            ->assertSee('resident-health-action--edit', false)
            ->assertSee('Edit')
            ->assertSee('resident-health-action--back', false)
            ->assertSee('Kembali')
            ->assertSee(route('kesehatan-penduduk.edit', ['kesehatanPenduduk' => $history, 'search' => 'Siti']), false);

        $this->get('/kesehatan-penduduk/'.$history->id.'/edit?search=Siti')
            ->assertOk()
            ->assertSee('value="Sehat"', false)
            ->assertSee('value="PEMANTAUAN"', false)
            ->assertSee('name="status_kesehatan"', false)
            ->assertSee('name="usia_kehamilan"', false)
            ->assertSee('textarea name="keterangan"', false)
            ->assertSee('data-resident-age=""', false)
            ->assertSee('data-health-category', false)
            ->assertSee('data-health-section="pregnancy"', false);

        $this->put('/kesehatan-penduduk/'.$history->id, [
            'status_kesehatan' => 'Perlu tindak lanjut',
            'kategori_khusus' => 'BAYI_BALITA',
            'indikasi_stunting' => '1',
            'keterangan' => 'Catatan kontrol lanjutan.',
            'search' => 'Siti',
        ])
            ->assertRedirect(route('kesehatan-penduduk.show', ['kesehatanPenduduk' => $history, 'search' => 'Siti']));

        $this->assertDatabaseHas('kesehatan_penduduk', [
            'id' => $history->id,
            'status_kesehatan' => 'Perlu tindak lanjut',
            'kategori_khusus' => 'BAYI_BALITA',
            'indikasi_stunting' => true,
            'keterangan' => 'Catatan kontrol lanjutan.',
        ]);
    }

    public function test_add_form_accepts_standardized_dropdown_answers_and_rejects_other_values(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'domain.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);
        $resident = $this->createFamilyHead('7307010101010005', '7371100312900005', 'Penduduk Sehat');
        $resident->update([
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => now()->subYears(30)->toDateString(),
        ]);
        $payload = [
            'penduduk_id' => $resident->id,
            'status_kesehatan' => 'Sehat',
            'kategori_khusus' => 'IBU_HAMIL',
            'status_kehamilan' => 'HAMIL',
            'usia_kehamilan' => '20',
            'pemeriksaan_kehamilan' => 'Rutin',
            'tempat_pemeriksaan' => 'Puskesmas',
            'kebutuhan_pendampingan' => 'Gizi',
            'keterangan' => 'Perlu dicatat dengan teks bebas.',
        ];

        $this->actingAs($user)
            ->post('/kesehatan-penduduk', array_merge($payload, [
                'kategori_khusus' => 'BAYI_BALITA',
                'indikasi_stunting' => '0',
                'status_kehamilan' => '',
                'usia_kehamilan' => '',
                'pemeriksaan_kehamilan' => '',
                'tempat_pemeriksaan' => '',
            ]))
            ->assertSessionHasErrors('kategori_khusus');
        $this->assertSame(0, KesehatanPenduduk::query()->count());

        $this->post('/kesehatan-penduduk', array_merge($payload, [
            'status_kehamilan' => 'TIDAK_HAMIL',
        ]))
            ->assertSessionHasErrors('status_kehamilan');
        $this->assertSame(0, KesehatanPenduduk::query()->count());

        $this->actingAs($user)
            ->post('/kesehatan-penduduk', array_merge($payload, ['status_kesehatan' => 'Sembuh total']))
            ->assertSessionHasErrors('status_kesehatan');
        $this->assertSame(0, KesehatanPenduduk::query()->count());

        $this->post('/kesehatan-penduduk', $payload)
            ->assertRedirect('/kesehatan-penduduk');

        $this->assertDatabaseHas('kesehatan_penduduk', [
            'penduduk_id' => $resident->id,
            'status_kesehatan' => 'Sehat',
            'kategori_khusus' => 'IBU_HAMIL',
            'usia_kehamilan' => 20,
            'keterangan' => 'Perlu dicatat dengan teks bebas.',
        ]);
    }

    public function test_pregnancy_category_is_rejected_for_male_resident(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'domain.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);
        $resident = $this->createFamilyHead('7307010101010006', '7371100312900006', 'Penduduk Laki-laki');
        $resident->update([
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => now()->subYears(30)->toDateString(),
        ]);

        $this->actingAs($user)
            ->post('/kesehatan-penduduk', [
                'penduduk_id' => $resident->id,
                'kategori_khusus' => 'IBU_HAMIL',
                'status_kehamilan' => 'HAMIL',
            ])
            ->assertSessionHasErrors('kategori_khusus');

        $this->assertSame(0, KesehatanPenduduk::query()->count());
    }

    public function test_edit_rejects_non_pregnant_status_for_pregnancy_category(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'domain.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);
        $resident = $this->createFamilyHead('7307010101010014', '7371100312900014', 'Ibu Edit Sehat');
        $resident->update([
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => now()->subYears(30)->toDateString(),
        ]);
        $history = KesehatanPenduduk::create([
            'penduduk_id' => $resident->id,
            'kategori_khusus' => 'IBU_HAMIL',
            'status_kehamilan' => 'HAMIL',
        ]);

        $this->actingAs($user)
            ->put('/kesehatan-penduduk/'.$history->id, [
                'kategori_khusus' => 'IBU_HAMIL',
                'status_kehamilan' => 'TIDAK_HAMIL',
                'indikasi_stunting' => '0',
            ])
            ->assertSessionHasErrors('status_kehamilan');

        $this->assertDatabaseHas('kesehatan_penduduk', [
            'id' => $history->id,
            'kategori_khusus' => 'IBU_HAMIL',
            'status_kehamilan' => 'HAMIL',
        ]);
    }

    public function test_infant_and_elderly_categories_follow_resident_age(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'domain.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);
        $baby = $this->createFamilyHead('7307010101010007', '7371100312900007', 'Anak Sehat');
        $baby->update(['tanggal_lahir' => now()->subYears(2)->toDateString()]);
        $elder = $this->createFamilyHead('7307010101010008', '7371100312900008', 'Lansia Sehat');
        $elder->update(['tanggal_lahir' => now()->subYears(65)->toDateString()]);

        $this->actingAs($user)
            ->post('/kesehatan-penduduk', [
                'penduduk_id' => $baby->id,
                'kategori_khusus' => 'BAYI_BALITA',
                'indikasi_stunting' => '0',
            ])
            ->assertRedirect('/kesehatan-penduduk');

        $this->post('/kesehatan-penduduk', [
            'penduduk_id' => $elder->id,
            'kategori_khusus' => 'LANSIA',
            'kebutuhan_pendampingan' => 'Kesehatan',
        ])->assertRedirect('/kesehatan-penduduk');

        $this->assertDatabaseHas('kesehatan_penduduk', [
            'penduduk_id' => $baby->id,
            'kategori_khusus' => 'BAYI_BALITA',
            'indikasi_stunting' => false,
        ]);
        $this->assertDatabaseHas('kesehatan_penduduk', [
            'penduduk_id' => $elder->id,
            'kategori_khusus' => 'LANSIA',
            'kebutuhan_pendampingan' => 'Kesehatan',
        ]);

        $elderHistory = KesehatanPenduduk::query()->where('penduduk_id', $elder->id)->firstOrFail();
        $this->get('/kesehatan-penduduk/'.$elderHistory->id.'/edit')
            ->assertOk()
            ->assertSee('data-resident-age="65"', false)
            ->assertSee('data-resident-gender=""', false)
            ->assertSee('data-health-support-label', false);
    }

    public function test_health_detail_only_shows_fields_for_its_category(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $baby = $this->createFamilyHead('7307010101010009', '7371100312900009', 'Bayi Detail');
        $babyHistory = KesehatanPenduduk::create([
            'penduduk_id' => $baby->id,
            'kategori_khusus' => 'BAYI_BALITA',
            'status_kesehatan' => 'Dalam pemantauan',
            'indikasi_stunting' => true,
            'status_kehamilan' => 'HAMIL',
            'usia_kehamilan' => 20,
        ]);

        $elder = $this->createFamilyHead('7307010101010010', '7371100312900010', 'Lansia Detail');
        $elderHistory = KesehatanPenduduk::create([
            'penduduk_id' => $elder->id,
            'kategori_khusus' => 'LANSIA',
            'status_kesehatan' => 'Perlu tindak lanjut',
            'indikasi_stunting' => true,
            'status_kehamilan' => 'HAMIL',
            'usia_kehamilan' => 24,
            'kebutuhan_pendampingan' => 'Kesehatan',
        ]);

        $pregnant = $this->createFamilyHead('7307010101010011', '7371100312900011', 'Ibu Detail');
        $pregnantHistory = KesehatanPenduduk::create([
            'penduduk_id' => $pregnant->id,
            'kategori_khusus' => 'IBU_HAMIL',
            'status_kehamilan' => 'HAMIL',
            'usia_kehamilan' => 24,
            'pemeriksaan_kehamilan' => 'Rutin',
            'tempat_pemeriksaan' => 'Puskesmas',
        ]);

        $this->actingAs($user)
            ->get('/kesehatan-penduduk/'.$babyHistory->id)
            ->assertOk()
            ->assertSee('Alamat rumah')
            ->assertSee('Jl. Persatuan No. 10')
            ->assertSee('Lingkungan')
            ->assertSee('Bongki')
            ->assertSee('RW')
            ->assertSee('RT')
            ->assertSee('001')
            ->assertSee('Status kesehatan bayi dan balita')
            ->assertSee('Indikasi stunting')
            ->assertDontSee('Status kehamilan')
            ->assertDontSee('Usia kehamilan');

        $this->get('/kesehatan-penduduk/'.$elderHistory->id)
            ->assertOk()
            ->assertSee('Kondisi kesehatan lansia')
            ->assertSee('Kebutuhan pendampingan lansia')
            ->assertDontSee('Indikasi stunting')
            ->assertDontSee('Status kehamilan')
            ->assertDontSee('Usia kehamilan');

        $this->get('/kesehatan-penduduk/'.$pregnantHistory->id)
            ->assertOk()
            ->assertSee('Status kehamilan')
            ->assertSee('Usia kehamilan')
            ->assertSee('24 minggu')
            ->assertSee('Pemeriksaan kehamilan')
            ->assertSee('Tempat pemeriksaan')
            ->assertDontSee('Indikasi stunting');
    }

    private function createFamilyHead(string $noKk, string $nik, string $name): Penduduk
    {
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-'.$noKk,
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);
        $family = Keluarga::create([
            'no_kk' => $noKk,
            'nik_kepala_keluarga' => $nik,
            'nama_kepala_keluarga' => $name,
            'alamat_lengkap' => 'Jl. Persatuan No. 10',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);

        return $family->penduduk()->where('hubungan_keluarga', 'Kepala Keluarga')->firstOrFail();
    }
}
