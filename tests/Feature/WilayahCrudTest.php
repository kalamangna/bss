<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\Wilayah;
use App\Models\Keluarga;
use App\Models\Penduduk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WilayahCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_wilayah(): void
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

        $this->actingAs($user)
            ->put('/wilayah/'.$wilayah->id, [
                'kode_wilayah' => 'BKG-001-UPDATED',
                'lingkungan' => 'Bongki Timur',
                'rw' => '002',
                'rt' => '003',
                'status_aktif' => true,
            ])
            ->assertRedirect('/wilayah');

        $this->assertDatabaseHas('wilayah', [
            'id' => $wilayah->id,
            'kode_wilayah' => 'BKG-001-UPDATED',
            'lingkungan' => 'Bongki Timur',
        ]);
    }

    public function test_admin_can_delete_wilayah_without_dependents(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-002',
            'lingkungan' => 'Bongki Selatan',
            'rw' => '003',
            'rt' => '004',
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->delete('/wilayah/'.$wilayah->id)
            ->assertRedirect('/wilayah');

        $this->assertDatabaseMissing('wilayah', ['id' => $wilayah->id]);
    }

    public function test_admin_can_view_wilayah_population_mapping(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-003',
            'lingkungan' => 'Paruntu',
            'rw' => '001',
            'rt' => '002',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7300000000000003',
            'nama_kepala_keluarga' => 'Kepala Wilayah Uji',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
        Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7300000000000004',
            'nama_lengkap' => 'Penduduk Wilayah Uji',
            'hubungan_keluarga' => 'Anak',
            'tanggal_lahir' => '2010-01-01',
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->get('/wilayah/'.$wilayah->id)
            ->assertOk()
            ->assertSee('Pemetaan kependudukan')
            ->assertSee('Kelompok usia penduduk')
            ->assertSee('Wajib pilih')
            ->assertSee('Keluarga penerima bantuan');
    }

    public function test_public_can_view_each_kelurahan_reference_map(): void
    {
        foreach (['batas-lingkungan', 'lingkungan'] as $map) {
            $this->get(route('public.reference-village-map', $map))
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf')
                ->assertHeader('x-content-type-options', 'nosniff');
        }
    }

    public function test_unknown_kelurahan_reference_map_is_not_served(): void
    {
        $this->get(route('public.reference-village-map', 'unknown-map'))
            ->assertNotFound();
    }

    public function test_resident_map_lists_active_wilayah_without_residents(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        Wilayah::create([
            'kode_wilayah' => 'BKG-004',
            'lingkungan' => 'Lingkungan Popanda',
            'rw' => '002',
            'rt' => '001',
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->get('/peta-penduduk')
            ->assertOk()
            ->assertSee('Peta referensi wilayah Kelurahan Bongki')
            ->assertSee('Cakupan peta')
            ->assertSee('bongki-rt-boundaries.geojson')
            ->assertDontSee('unpkg.com/leaflet')
            ->assertDontSee('rbi-2022-sinjai-admin.geojson')
            ->assertDontSee('73070700040001_WS.jpg')
            ->assertSee('Lingkungan Popanda');
    }

    public function test_bongki_reference_boundary_data_contains_all_rt_areas(): void
    {
        $path = public_path('data/bongki-rt-boundaries.geojson');

        $this->assertFileExists($path);

        $geojson = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        $environmentCounts = collect($geojson['features'])
            ->countBy(fn (array $feature): string => $feature['properties']['environment'])
            ->all();

        $this->assertSame('FeatureCollection', $geojson['type']);
        $this->assertCount(28, $geojson['features']);
        $this->assertSame([
            'BENTENG' => 10,
            'PARUNTU' => 8,
            'POPANDA' => 4,
            'SAMAENRE' => 6,
        ], $environmentCounts);
        $this->assertSame('Polygon', $geojson['features'][0]['geometry']['type']);
        $this->assertSame('001', $geojson['features'][0]['properties']['rt']);
        $this->assertSame('001', $geojson['features'][0]['properties']['rw']);

        $paruntuRw002Rt004 = collect($geojson['features'])->first(fn (array $feature): bool => $feature['properties']['environment'] === 'PARUNTU'
            && $feature['properties']['rw'] === '002'
            && $feature['properties']['rt'] === '004');

        $this->assertNotNull($paruntuRw002Rt004);
        $this->assertSame(21, count($paruntuRw002Rt004['geometry']['coordinates'][0]));
        $this->assertSame([120.2537716060153, -5.113191460804714], $paruntuRw002Rt004['geometry']['coordinates'][0][0]);
        $this->assertSame($paruntuRw002Rt004['geometry']['coordinates'][0][0], end($paruntuRw002Rt004['geometry']['coordinates'][0]));
    }

}
