<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function grantUserManagement(Role $role): void
    {
        $permission = Permission::create(['name' => 'users.manage']);
        $role->permissions()->attach($permission);
    }

    public function test_only_super_admin_can_manage_users(): void
    {
        $adminRole = Role::create(['name' => 'ADMIN']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $this->actingAs($admin)
            ->get('/users')
            ->assertForbidden();
    }

    public function test_super_admin_can_create_user_with_role(): void
    {
        $superAdminRole = Role::create(['name' => 'SUPER ADMIN']);
        $this->grantUserManagement($superAdminRole);
        $petugasRole = Role::create(['name' => 'PETUGAS']);
        $superAdmin = User::factory()->create(['role_id' => $superAdminRole->id]);

        $this->actingAs($superAdmin)
            ->post('/users', [
                'name' => 'Petugas Bongki',
                'username' => 'petugas-bongki',
                'email' => 'petugas@example.test',
                'role_id' => $petugasRole->id,
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect('/users');

        $this->assertDatabaseHas('users', [
            'email' => 'petugas@example.test',
            'username' => 'petugas-bongki',
            'role_id' => $petugasRole->id,
        ]);
    }

    public function test_super_admin_can_open_user_edit_page(): void
    {
        $superAdminRole = Role::create(['name' => 'SUPER ADMIN']);
        $this->grantUserManagement($superAdminRole);
        $superAdmin = User::factory()->create(['role_id' => $superAdminRole->id]);
        $user = User::factory()->create(['name' => 'Petugas Bongki']);

        $this->actingAs($superAdmin)
            ->get('/users/'.$user->id.'/edit')
            ->assertOk()
            ->assertSee('Edit user')
            ->assertSee('Petugas Bongki')
            ->assertSee('complaint-layout', false)
            ->assertSee('admin-glass-page', false)
            ->assertSee('ring-1 ring-emerald-950/5', false);
    }

    public function test_super_admin_can_open_user_detail_page(): void
    {
        $superAdminRole = Role::create(['name' => 'SUPER ADMIN']);
        $this->grantUserManagement($superAdminRole);
        $superAdmin = User::factory()->create(['role_id' => $superAdminRole->id]);
        $user = User::factory()->create([
            'name' => 'Petugas Bongki',
            'email' => 'petugas@example.test',
        ]);

        $this->actingAs($superAdmin)
            ->get('/users/'.$user->id)
            ->assertOk()
            ->assertSee('Detail User')
            ->assertSee('Petugas Bongki')
            ->assertSee('petugas@example.test')
            ->assertDontSee('aria-label="Edit Petugas Bongki"', false)
            ->assertSee('Kembali');
    }

    public function test_users_page_uses_the_shared_greeting_and_topbar_search(): void
    {
        $superAdminRole = Role::create(['name' => 'SUPER ADMIN']);
        $this->grantUserManagement($superAdminRole);
        $superAdmin = User::factory()->create(['role_id' => $superAdminRole->id]);
        User::factory()->create(['role_id' => Role::create(['name' => 'PETUGAS'])->id]);

        $this->actingAs($superAdmin)
            ->get('/users')
            ->assertOk()
            ->assertSee('id="bss-greeting-line"', false)
            ->assertSee('class="topbar-search"', false)
            ->assertSee('bss-glass-layout', false)
            ->assertSee('complaint-layout', false)
            ->assertSee('admin-glass-page', false)
            ->assertSee('title="Lihat"', false)
            ->assertSee('title="Edit"', false)
            ->assertSee('Akun yang sedang digunakan tidak dapat dihapus', false)
            ->assertSee('bg-sky-50', false)
            ->assertSee('bg-amber-50', false)
            ->assertSee('bg-rose-50', false)
            ->assertSee('disabled', false)
            ->assertSee('data-password-toggle', false)
            ->assertSee('aria-label="Tampilkan password"', false)
            ->assertSee('aria-label="Tampilkan konfirmasi password"', false);
    }

    public function test_super_admin_can_search_users_by_name_email_or_role(): void
    {
        $superAdminRole = Role::create(['name' => 'SUPER ADMIN']);
        $this->grantUserManagement($superAdminRole);
        $petugasRole = Role::create(['name' => 'PETUGAS']);
        $superAdmin = User::factory()->create(['role_id' => $superAdminRole->id]);
        User::factory()->create([
            'name' => 'Petugas Bongki',
            'email' => 'petugas@example.test',
            'role_id' => $petugasRole->id,
        ]);
        User::factory()->create([
            'name' => 'Admin Kecamatan',
            'email' => 'admin@example.test',
            'role_id' => $superAdminRole->id,
        ]);

        $this->actingAs($superAdmin)
            ->get('/users?search=petugas')
            ->assertOk()
            ->assertSee('Petugas Bongki')
            ->assertSee('petugas@example.test')
            ->assertDontSee('Admin Kecamatan')
            ->assertSee('1 akun ditemukan');

        $this->actingAs($superAdmin)
            ->get('/users?search=SUPER%20ADMIN')
            ->assertOk()
            ->assertSee('Admin Kecamatan')
            ->assertDontSee('Petugas Bongki');
    }

    public function test_super_admin_cannot_delete_current_account(): void
    {
        $role = Role::create(['name' => 'SUPER ADMIN']);
        $this->grantUserManagement($role);
        $superAdmin = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($superAdmin)
            ->delete('/users/'.$superAdmin->id)
            ->assertRedirect('/users')
            ->assertSessionHasErrors('user');

        $this->assertDatabaseHas('users', ['id' => $superAdmin->id]);
    }

    public function test_inactive_user_cannot_access_dashboard(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id, 'status' => false]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertForbidden();
    }

    public function test_successful_login_updates_last_login(): void
    {
        $role = Role::create(['name' => 'SUPER ADMIN']);
        $user = User::factory()->create([
            'role_id' => $role->id,
            'email' => 'login@example.test',
            'last_login' => null,
        ]);

        $this->post('/login', [
            'email' => 'login@example.test',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertNotNull($user->fresh()->last_login);
    }

    public function test_logout_redirects_to_public_homepage(): void
    {
        $role = Role::create(['name' => 'SUPER ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }
}
