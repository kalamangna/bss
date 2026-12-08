<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManualDataEntryNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_navigation_uses_module_crud_instead_of_pendataan_pages(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('name', 'ADMIN')->value('id'),
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Pendataan')
            ->assertSee(route('keluarga.index'), false)
            ->assertSee(route('penduduk.index'), false);

        $this->actingAs($admin)
            ->get(route('keluarga.index'))
            ->assertOk();
    }

    public function test_pendataan_pages_and_submission_endpoints_are_removed_without_deleting_history_tables(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('name', 'ADMIN')->value('id'),
        ]);

        $this->actingAs($admin)->get('/pendataan')->assertNotFound();
        $this->actingAs($admin)->get('/pendataan/1')->assertNotFound();
        $this->actingAs($admin)->get('/pendataan-lapangan')->assertNotFound();
        $this->actingAs($admin)->post('/pendataan')->assertNotFound();
        $this->actingAs($admin)->post('/pendataan-lapangan')->assertNotFound();

        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('pendataan'));
    }
}
