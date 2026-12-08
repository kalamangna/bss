<?php

namespace Tests\Feature;

use App\Models\EkonomiKeluarga;
use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Models\Role;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EkonomiKeluargaSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_income_upper_bound_is_displayed_as_income_range(): void
    {
        $family = $this->family('7307010101010040', 'Keluarga Penghasilan');
        $economy = EkonomiKeluarga::create([
            'keluarga_id' => $family->id,
            'penghasilan_keluarga' => 1000000,
        ]);

        $this->assertSame('Rp 500.000 - Rp 1.000.000', $economy->penghasilanRangeLabel());
    }

    public function test_admin_can_search_economic_profiles_by_family_or_resident_identity(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $firstFamily = $this->family('7307010101010001', 'Nur Rahmat');
        Penduduk::create([
            'keluarga_id' => $firstFamily->id,
            'nik' => '7371100312900006',
            'nama_lengkap' => 'Nur Rahmat',
            'hubungan_keluarga' => 'Kepala Keluarga',
            'status_aktif' => true,
        ]);
        $firstProfile = EkonomiKeluarga::create(['keluarga_id' => $firstFamily->id]);

        $secondFamily = $this->family('7307010101010002', 'Siti Aminah');
        $secondProfile = EkonomiKeluarga::create(['keluarga_id' => $secondFamily->id]);

        foreach (['7307010101010001', '7371100312900006', 'Nur Rahmat'] as $search) {
            $this->actingAs($user)
                ->get('/ekonomi-keluarga?search='.urlencode($search))
                ->assertOk()
                ->assertSee('id="bss-topbar"', false)
                ->assertSee('class="economy-page', false)
                ->assertViewHas('ekonomi', function ($ekonomi) use ($firstProfile, $secondProfile): bool {
                    return $ekonomi->pluck('id')->all() === [$firstProfile->id]
                        && ! $ekonomi->pluck('id')->contains($secondProfile->id);
                });
        }

        $this->actingAs($user)
            ->get(route('ekonomi-keluarga.show', $firstProfile))
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="economy-page', false);

        $this->actingAs($user)
            ->get(route('ekonomi-keluarga.edit', $firstProfile))
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="economy-page', false)
            ->assertSee('name="penghasilan_keluarga"', false);
    }

    private function family(string $noKk, string $name): Keluarga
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
            'nama_kepala_keluarga' => $name,
            'alamat_lengkap' => 'Jl. Persatuan No. 10',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
    }
}
