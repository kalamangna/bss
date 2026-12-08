<?php

namespace Tests\Feature;

use App\Models\Keluarga;
use App\Models\KesehatanKeluarga;
use App\Models\KesehatanPenduduk;
use App\Models\Penduduk;
use App\Models\Role;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KesehatanKeluargaSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_search_health_profiles_by_head_nik_family_number_or_name(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $firstFamily = $this->family('7307010101010001', '7371100312900006', 'Nur Rahmat');
        $firstProfile = KesehatanKeluarga::create(['keluarga_id' => $firstFamily->id]);
        $secondFamily = $this->family('7307010101010002', '7371100312900007', 'Siti Aminah');
        $secondProfile = KesehatanKeluarga::create(['keluarga_id' => $secondFamily->id]);

        foreach (['7371100312900006', '7307010101010001', 'Nur Rahmat'] as $search) {
            $this->actingAs($user)
                ->get('/kesehatan-keluarga?search='.urlencode($search))
                ->assertOk()
                ->assertViewHas('kesehatan', function ($kesehatan) use ($firstProfile, $secondProfile): bool {
                    return $kesehatan->pluck('id')->all() === [$firstProfile->id]
                        && ! $kesehatan->pluck('id')->contains($secondProfile->id);
                });
        }
    }

    public function test_family_health_list_shows_distinct_resident_counts_for_each_category(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $family = $this->family('7307010101010013', '7371100312900013', 'Keluarga Sehat');
        $baby = $family->penduduk()->create([
            'nik' => '7371100312900023',
            'nama_lengkap' => 'Bayi Sehat',
            'hubungan_keluarga' => 'Anak',
            'tanggal_lahir' => now()->subYears(2)->toDateString(),
            'status_aktif' => true,
        ]);
        $mother = $family->penduduk()->create([
            'nik' => '7371100312900024',
            'nama_lengkap' => 'Ibu Hamil',
            'hubungan_keluarga' => 'Istri/Suami',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => now()->subYears(30)->toDateString(),
            'status_aktif' => true,
        ]);
        $elder = $family->penduduk()->create([
            'nik' => '7371100312900025',
            'nama_lengkap' => 'Lansia Sehat',
            'hubungan_keluarga' => 'Orang Tua',
            'tanggal_lahir' => now()->subYears(65)->toDateString(),
            'status_aktif' => true,
        ]);
        KesehatanPenduduk::create([
            'penduduk_id' => $mother->id,
            'kategori_khusus' => 'IBU_HAMIL',
            'status_kehamilan' => 'HAMIL',
        ]);
        KesehatanPenduduk::create([
            'penduduk_id' => $mother->id,
            'kategori_khusus' => 'IBU_HAMIL',
            'status_kehamilan' => 'HAMIL',
        ]);
        KesehatanKeluarga::create([
            'keluarga_id' => $family->id,
            'ada_bayi_balita' => false,
            'ada_ibu_hamil' => false,
            'ada_lansia' => false,
        ]);

        $this->actingAs($user)
            ->get('/kesehatan-keluarga')
            ->assertOk()
            ->assertSee('health-layout', false)
            ->assertSee('health-page', false)
            ->assertSee('id="bss-topbar"', false)
            ->assertViewHas('kesehatan', function ($profiles) use ($baby, $mother, $elder): bool {
                $profile = $profiles->first();

                return $profile->bayi_balita_count === 1
                    && $profile->ibu_hamil_count === 1
                    && $profile->lansia_count === 1
                    && $profile->keluarga->penduduk->contains('id', $baby->id)
                    && $profile->keluarga->penduduk->contains('id', $mother->id)
                    && $profile->keluarga->penduduk->contains('id', $elder->id);
            });
    }

    public function test_admin_can_save_member_followups_from_family_health_profile(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $family = $this->family('7307010101010003', '7371100312900008', 'Keluarga Sehat');
        $baby = $family->penduduk()->create([
            'nik' => '7371100312900011',
            'nama_lengkap' => 'Bayi Sehat',
            'hubungan_keluarga' => 'Anak',
            'tanggal_lahir' => now()->subYears(2)->toDateString(),
            'status_aktif' => true,
        ]);
        $mother = $family->penduduk()->create([
            'nik' => '7371100312900012',
            'nama_lengkap' => 'Ibu Sehat',
            'hubungan_keluarga' => 'Istri/Suami',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => now()->subYears(30)->toDateString(),
            'status_aktif' => true,
        ]);
        $elder = $family->penduduk()->create([
            'nik' => '7371100312900013',
            'nama_lengkap' => 'Lansia Sehat',
            'hubungan_keluarga' => 'Orang Tua',
            'tanggal_lahir' => now()->subYears(65)->toDateString(),
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->post('/kesehatan-keluarga', [
                'keluarga_id' => $family->id,
                'ada_bayi_balita' => '1',
                'ada_ibu_hamil' => '1',
                'ada_lansia' => '1',
                'bayi_balita_penduduk_ids' => [$baby->id],
                'lansia_penduduk_ids' => [$elder->id],
                'ibu_hamil_followups' => [[
                    'penduduk_id' => $mother->id,
                    'usia_kehamilan' => 20,
                    'pemeriksaan_kehamilan' => 'Rutin',
                    'tempat_pemeriksaan' => 'Posyandu Bongki',
                ]],
            ])
            ->assertRedirect('/kesehatan-keluarga');

        $this->assertDatabaseHas('kesehatan_keluarga', ['keluarga_id' => $family->id, 'ada_bayi_balita' => true, 'ada_ibu_hamil' => true, 'ada_lansia' => true]);
        $this->assertDatabaseHas('kesehatan_penduduk', ['penduduk_id' => $baby->id, 'kategori_khusus' => 'BAYI_BALITA']);
        $this->assertDatabaseHas('kesehatan_penduduk', ['penduduk_id' => $mother->id, 'kategori_khusus' => 'IBU_HAMIL', 'usia_kehamilan' => 20]);
        $this->assertDatabaseHas('kesehatan_penduduk', ['penduduk_id' => $elder->id, 'kategori_khusus' => 'LANSIA']);
        $this->assertSame(3, KesehatanPenduduk::query()->count());

        $this->actingAs($user)
            ->get('/kesehatan-keluarga/'.KesehatanKeluarga::query()->where('keluarga_id', $family->id)->firstOrFail()->id)
            ->assertOk()
            ->assertSee('Belum dicatat');

        KesehatanPenduduk::create([
            'penduduk_id' => $baby->id,
            'kategori_khusus' => 'BAYI_BALITA',
            'status_kesehatan' => 'Sehat',
            'indikasi_stunting' => false,
        ]);

        $familyDetail = $this->actingAs($user)
            ->get('/kesehatan-keluarga/'.KesehatanKeluarga::query()->where('keluarga_id', $family->id)->firstOrFail()->id)
            ->assertOk()
            ->assertSee('Tindak lanjut anggota keluarga')
            ->assertSee('RINCIAN TINDAK LANJUT')
            ->assertSee('Bayi/balita')
            ->assertSee('Ibu hamil')
            ->assertSee('Lansia')
            ->assertSee('20 minggu')
            ->assertSee('Indikasi stunting')
            ->assertSee('Status kehamilan')
            ->assertSee('Kondisi kesehatan lansia')
            ->assertSee('<div><dt class="text-xs text-slate-500">Status kesehatan bayi/balita</dt><dd class="font-medium">Sehat</dd></div>', false)
            ->assertDontSee('>USIA KEHAMILAN</th>', false)
            ->assertSee('Jumlah bayi/balita')
            ->assertSee('Jumlah ibu hamil')
            ->assertSee('Jumlah lansia')
            ->assertViewHas('kesehatan', fn ($profile): bool => $profile->bayi_balita_count === 1
                && $profile->ibu_hamil_count === 1
                && $profile->lansia_count === 1);
        $this->assertSame(1, substr_count($familyDetail->getContent(), $baby->nik));

        $profile = KesehatanKeluarga::query()->where('keluarga_id', $family->id)->firstOrFail();
        $pregnancyRecord = KesehatanPenduduk::query()
            ->where('penduduk_id', $mother->id)
            ->where('kategori_khusus', 'IBU_HAMIL')
            ->firstOrFail();
        $this->actingAs($user)
            ->get('/kesehatan-keluarga/'.$profile->id.'/edit')
            ->assertOk()
            ->assertSee('Anggota bayi/balita')
            ->assertSee('Tindak lanjut ibu hamil')
            ->assertSee('Anggota lansia')
            ->assertSee('Tindak lanjut tersimpan')
            ->assertSee('Bayi Sehat - 7371100312900011')
            ->assertSee('Ibu Sehat - 7371100312900012');

        KesehatanPenduduk::create([
            'penduduk_id' => $baby->id,
            'kategori_khusus' => 'BAYI_BALITA',
            'keterangan' => 'Duplicate legacy follow-up.',
        ]);

        $this->actingAs($user)
            ->put('/kesehatan-keluarga/'.$profile->id, [
                'ada_bayi_balita' => '1',
                'bayi_balita_penduduk_ids' => [$baby->id],
                'ada_ibu_hamil' => '1',
                'ibu_hamil_followups' => [[
                    'record_id' => $pregnancyRecord->id,
                    'penduduk_id' => $mother->id,
                    'usia_kehamilan' => 22,
                    'pemeriksaan_kehamilan' => 'Rutin',
                    'tempat_pemeriksaan' => 'Posyandu Bongki',
                ]],
            ])
            ->assertRedirect('/kesehatan-keluarga/'.$profile->id);

        $this->assertSame(5, KesehatanPenduduk::query()->count());
        $this->assertDatabaseHas('kesehatan_penduduk', ['id' => $pregnancyRecord->id, 'usia_kehamilan' => 22]);
        $updatedDetail = $this->get('/kesehatan-keluarga/'.$profile->id)->assertOk();
        $this->assertSame(1, substr_count($updatedDetail->getContent(), $baby->nik));
    }

    private function family(string $noKk, string $nik, string $name): Keluarga
    {
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-'.$noKk,
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);

        return Keluarga::create([
            'no_kk' => $noKk,
            'nik_kepala_keluarga' => $nik,
            'nama_kepala_keluarga' => $name,
            'alamat_lengkap' => 'Jl. Persatuan No. 10',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
    }
}
