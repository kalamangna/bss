<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_endpoints_are_disabled_and_admin_dashboard_uses_manual_data_actions(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $this->grant($role, ['dashboard.view']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->assertFalse(Route::has('import.index'));
        $this->assertFalse(Route::has('import.batch.store'));
        $this->assertFalse(Route::has('import.csv.store'));
        $this->actingAs($user)
            ->get('/import')
            ->assertNotFound();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Data penduduk')
            ->assertDontSee('Import data');
    }

    private function grant(Role $role, array $names): void
    {
        $permissions = collect($names)->map(fn (string $name) => Permission::create(['name' => $name]));
        $role->permissions()->attach($permissions->pluck('id'));
    }

    public function test_admin_can_access_wilayah(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->get('/wilayah')
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('id="bss-sidebar-toggle"', false)
            ->assertSee('id="bss-theme-toggle"', false);

        $this->actingAs($user)
            ->get('/jabatan')
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('id="bss-sidebar-toggle"', false)
            ->assertSee('id="bss-theme-toggle"', false);
    }

    public function test_admin_jabatan_page_uses_dashboard_card_theme(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->get('/jabatan')
            ->assertOk()
            ->assertSee('class="jabatan-page', false)
            ->assertSee('class="jabatan-card', false)
            ->assertSee('Tambah Jabatan');
    }

    public function test_dashboard_shows_shortcut_cards_only_when_the_user_can_access_them(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permissions = collect(['dashboard.view', 'service-applications.view', 'complaints.view'])
            ->map(fn (string $name) => Permission::query()->firstOrCreate(['name' => $name]));
        $role->permissions()->attach($permissions->pluck('id'));
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('aria-label="Akses menu utama"', false)
            ->assertSee(route('permohonan-layanan.index'), false)
            ->assertSee(route('lapor-bongki-admin.index'), false)
            ->assertSee(route('penduduk.map'), false)
            ->assertSee(route('desil-dtsn.index'), false);

        $petugasRole = Role::create(['name' => 'PETUGAS']);
        $dashboardPermission = Permission::query()->firstOrCreate(['name' => 'dashboard.view']);
        $petugasRole->permissions()->attach($dashboardPermission->id);
        $petugas = User::factory()->create(['role_id' => $petugasRole->id]);

        $this->actingAs($petugas)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee(route('penduduk.map'), false)
            ->assertSee(route('desil-dtsn.index'), false)
            ->assertDontSee(route('permohonan-layanan.index'), false)
            ->assertDontSee(route('lapor-bongki-admin.index'), false);
    }

    public function test_petugas_sidebar_excludes_field_collection_menu(): void
    {
        $role = Role::create(['name' => 'PETUGAS']);
        $this->grant($role, ['dashboard.view']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertDontSee('Pendataan Lapangan');
    }

    public function test_pimpinan_can_access_dashboard_and_audit_log(): void
    {
        $role = Role::create(['name' => 'PIMPINAN']);
        $this->grant($role, ['dashboard.view', 'audit.view']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Keluarga aktif')
            ->assertSee('Status pekerjaan')
            ->assertSee('Keluarga per wilayah')
                ->assertSee('Klasifikasi usia')
            ->assertSee('Pendataan terbaru');

        $this->actingAs($user)
            ->get('/audit')
            ->assertOk()
            ->assertSee('Audit Log')
            ->assertSee('id="bss-greeting-line"', false)
            ->assertSee('>Nomor</th>', false)
            ->assertSee('>Waktu</th>', false)
            ->assertSee('>Tabel/Record</th>', false)
            ->assertSee('text-center', false)
            ->assertSee('audit-filter-toolbar', false)
            ->assertSee('audit-filter-label--blue', false)
            ->assertSee('body.dark-mode .audit-filter-toolbar', false)
            ->assertDontSee('text-amber-700">BSS Bongki</p>', false);

        $this->assertFalse(Route::has('data-quality.index'));
        $this->actingAs($user)
            ->get('/kualitas-data')
            ->assertNotFound();
    }

    public function test_audit_log_shows_greeting_without_brand_label(): void
    {
        $role = Role::create(['name' => 'PIMPINAN']);
        $this->grant($role, ['audit.view']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->get('/audit')
            ->assertOk()
            ->assertSee('Audit Log')
            ->assertSee('id="bss-greeting-line"', false)
            ->assertSee('>Nomor</th>', false)
            ->assertSee('>Waktu</th>', false)
            ->assertSee('>Tabel/Record</th>', false)
            ->assertDontSee('Filter audit log')
            ->assertDontSee('Terapkan filter')
            ->assertDontSee('text-amber-700">BSS Bongki</p>', false);
    }

    public function test_pimpinan_can_read_wilayah(): void
    {
        $role = Role::create(['name' => 'PIMPINAN']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->get('/wilayah')
            ->assertOk();
    }

    public function test_pimpinan_cannot_write_wilayah(): void
    {
        $role = Role::create(['name' => 'PIMPINAN']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->post('/wilayah', [])
            ->assertForbidden();
    }
}
