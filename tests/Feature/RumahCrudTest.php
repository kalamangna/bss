<?php

namespace Tests\Feature;

use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Models\Role;
use App\Models\Rumah;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RumahCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::create(['name' => 'ADMIN']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function keluarga(string $kode, string $noKk): Keluarga
    {
        $wilayah = Wilayah::create([
            'kode_wilayah' => $kode,
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);

        return Keluarga::create([
            'no_kk' => $noKk,
            'nama_kepala_keluarga' => 'Kepala Keluarga',
            'alamat_lengkap' => 'Jl. Persatuan No. 10',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
    }

    public function test_admin_can_create_and_update_rumah_links(): void
    {
        $user = $this->admin();
        $firstFamily = $this->keluarga('BKG-001', '7307010101010001');
        $secondFamily = $this->keluarga('BKG-002', '7307010101010002');
        Penduduk::create([
            'keluarga_id' => $secondFamily->id,
            'nik' => '7307010101010022',
            'nama_lengkap' => 'Anggota Keluarga Rumah',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->post('/rumah', [
                'status_kepemilikan' => 'Milik sendiri',
                'kondisi_umum' => 'Baik',
                'keluarga_ids' => [$firstFamily->id],
            ])
            ->assertRedirect('/rumah');

        $rumah = Rumah::query()->firstOrFail();
        $this->assertDatabaseHas('keluarga_rumah', ['rumah_id' => $rumah->id, 'keluarga_id' => $firstFamily->id]);

        $this->actingAs($user)
            ->put('/rumah/'.$rumah->id, [
                'status_kepemilikan' => 'Sewa',
                'kondisi_umum' => 'Perlu perbaikan',
                'keluarga_ids' => [$secondFamily->id],
            ])
            ->assertRedirect('/rumah/'.$rumah->id);

        $this->actingAs($user)
            ->get('/rumah/'.$rumah->id)
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="house-detail-page', false)
            ->assertSee('Sewa')
            ->assertSee('Perlu perbaikan')
            ->assertSee('Jl. Persatuan No. 10')
            ->assertSee('Bongki')
            ->assertSee('RW 001 / RT 001')
            ->assertSee('Keluarga yang terhubung')
            ->assertSee('Anggota Keluarga Rumah')
            ->assertSee('Anak');

        $this->assertDatabaseHas('rumah', ['id' => $rumah->id, 'status_kepemilikan' => 'Sewa']);
        $this->assertDatabaseMissing('keluarga_rumah', ['rumah_id' => $rumah->id, 'keluarga_id' => $firstFamily->id]);
        $this->assertDatabaseHas('keluarga_rumah', ['rumah_id' => $rumah->id, 'keluarga_id' => $secondFamily->id]);
    }

    public function test_house_requires_at_least_one_family_link(): void
    {
        $user = $this->admin();

        $this->actingAs($user)
            ->post('/rumah', [
                'status_kepemilikan' => 'Milik sendiri',
                'kondisi_umum' => 'Baik',
            ])
            ->assertSessionHasErrors('keluarga_ids');

        $this->assertDatabaseCount('rumah', 0);
    }

    public function test_unlinked_house_is_not_shown_in_house_list(): void
    {
        $user = $this->admin();
        $orphanHouse = Rumah::create(['status_kepemilikan' => 'Milik sendiri']);

        $this->actingAs($user)
            ->get('/rumah')
            ->assertOk()
            ->assertViewHas('rumah', fn ($houses) => ! $houses->pluck('id')->contains($orphanHouse->id));
    }

    public function test_rumah_create_form_uses_dropdowns_for_house_condition_fields(): void
    {
        $user = $this->admin();

        $this->actingAs($user)
            ->get('/rumah')
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="house-detail-page', false)
            ->assertSee('name="status_kepemilikan"', false)
            ->assertSee('name="kondisi_umum"', false)
            ->assertSee('name="jenis_lantai"', false)
            ->assertSee('name="jenis_atap"', false)
            ->assertSee('name="jenis_dinding"', false)
            ->assertSee('name="sumber_penerangan"', false)
            ->assertSee('name="daya_listrik"', false)
            ->assertSee('class="house-detail-card hidden space-y-5 p-6"', false)
            ->assertSee('Generate lokasi Maps', false)
            ->assertSee('openstreetmap.org/export/embed.html', false);
    }

    public function test_admin_can_search_rumah_by_family_or_resident_identity(): void
    {
        $user = $this->admin();
        $firstFamily = $this->keluarga('BKG-001', '7307010101010001');
        $firstFamily->update(['nama_kepala_keluarga' => 'Nur Rahmat']);
        Penduduk::create([
            'keluarga_id' => $firstFamily->id,
            'nik' => '7371100312900006',
            'nama_lengkap' => 'Nur Rahmat',
            'hubungan_keluarga' => 'Kepala Keluarga',
            'status_aktif' => true,
        ]);

        $secondFamily = $this->keluarga('BKG-002', '7307010101010002');
        $firstHouse = Rumah::create(['status_kepemilikan' => 'Milik sendiri']);
        $firstHouse->keluarga()->attach($firstFamily);
        $secondHouse = Rumah::create(['status_kepemilikan' => 'Sewa']);
        $secondHouse->keluarga()->attach($secondFamily);

        foreach (['7307010101010001', '7371100312900006', 'Nur Rahmat'] as $search) {
            $this->actingAs($user)
                ->get('/rumah?search='.urlencode($search))
                ->assertOk()
                ->assertViewHas('rumah', function ($rumah) use ($firstHouse, $secondHouse): bool {
                    return $rumah->pluck('id')->all() === [$firstHouse->id]
                        && ! $rumah->pluck('id')->contains($secondHouse->id);
                });
        }
    }

    public function test_rumah_create_form_has_photo_upload_fields(): void
    {
        $user = $this->admin();

        $this->actingAs($user)
            ->get('/rumah')
            ->assertOk()
            ->assertSee('foto_tampak_depan')
            ->assertSee('foto_tampak_samping')
            ->assertSee('foto_tampak_dalam');
    }

    public function test_rumah_edit_form_shows_saved_checkboxes_and_photo_previews(): void
    {
        Storage::fake('public');

        $user = $this->admin();
        $rumah = Rumah::create([
            'memiliki_toilet' => true,
            'memiliki_septic_tank' => true,
            'foto_tampak_depan' => 'rumah/depan.jpg',
            'foto_tampak_samping' => 'rumah/samping.jpg',
            'foto_tampak_dalam' => 'rumah/dalam.jpg',
        ]);

        $this->actingAs($user)
            ->get('/rumah/'.$rumah->id.'/edit')
            ->assertOk()
            ->assertSee('name="memiliki_toilet" value="1" checked', false)
            ->assertSee('name="memiliki_septic_tank" value="1" checked', false)
            ->assertSee('Foto saat ini tersimpan', false)
            ->assertSee(url('storage/rumah/depan.jpg'), false)
            ->assertSee(url('storage/rumah/samping.jpg'), false)
            ->assertSee(url('storage/rumah/dalam.jpg'), false);
    }

    public function test_admin_can_upload_house_photos(): void
    {
        Storage::fake('public');

        $user = $this->admin();
        $family = $this->keluarga('BKG-003', '7307010101010003');

        $this->actingAs($user)
            ->post('/rumah', [
                'status_kepemilikan' => 'Milik sendiri',
                'kondisi_umum' => 'Baik',
                'keluarga_ids' => [$family->id],
                'foto_tampak_depan' => UploadedFile::fake()->image('depan.jpg', 800, 600),
                'foto_tampak_samping' => UploadedFile::fake()->image('samping.jpg', 800, 600),
                'foto_tampak_dalam' => UploadedFile::fake()->image('dalam.jpg', 800, 600),
            ])
            ->assertRedirect('/rumah');

        $rumah = Rumah::query()->firstOrFail();

        $this->assertNotNull($rumah->foto_tampak_depan);
        $this->assertNotNull($rumah->foto_tampak_samping);
        $this->assertNotNull($rumah->foto_tampak_dalam);
        $this->assertTrue(Storage::disk('public')->exists($rumah->foto_tampak_depan));
        $this->assertTrue(Storage::disk('public')->exists($rumah->foto_tampak_samping));
        $this->assertTrue(Storage::disk('public')->exists($rumah->foto_tampak_dalam));
    }

    public function test_admin_can_delete_rumah_and_detach_family_links(): void
    {
        $user = $this->admin();
        $family = $this->keluarga('BKG-004', '7307010101010004');
        $rumah = Rumah::create(['status_kepemilikan' => 'Milik sendiri']);
        $rumah->keluarga()->attach($family->id);

        $this->actingAs($user)
            ->delete('/rumah/'.$rumah->id)
            ->assertRedirect('/rumah');

        $this->assertDatabaseMissing('rumah', ['id' => $rumah->id]);
        $this->assertDatabaseMissing('keluarga_rumah', ['rumah_id' => $rumah->id]);
    }
}
