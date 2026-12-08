<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_own_profile(): void
    {
        $role = Role::create(['name' => 'PETUGAS']);
        $user = User::factory()->create(['role_id' => $role->id, 'name' => 'Petugas Bongki']);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Profil Akun')
            ->assertSee('Petugas Bongki')
            ->assertSee('topbar-greeting-word')
            ->assertSee('aria-label="Selamat', false)
            ->assertSee('type="text" name="name"', false)
            ->assertSee('type="text" name="username"', false)
            ->assertDontSee('name="name" disabled', false)
            ->assertDontSee('name="username" disabled', false)
            ->assertDontSee('name="name" readonly', false)
            ->assertDontSee('name="username" readonly', false);
    }

    public function test_super_admin_role_is_shown_as_administrator_bss(): void
    {
        $role = Role::create(['name' => 'SUPER ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id, 'username' => 'superadmin']);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Administrator BSS')
            ->assertDontSee('SUPER ADMIN');
    }

    public function test_authenticated_user_can_update_own_profile_details(): void
    {
        $role = Role::create(['name' => 'PETUGAS']);
        $user = User::factory()->create(['role_id' => $role->id, 'username' => 'petugas-profile']);

        $response = $this->actingAs($user)
            ->followingRedirects()
            ->put(route('profile.update'), [
                'name' => 'Petugas Baru',
                'username' => 'petugas-baru',
                'email' => 'petugas-baru@example.test',
            ])
            ->assertOk()
            ->assertSee('Profil berhasil diperbarui.');

        $this->assertSame(1, substr_count($response->getContent(), 'Profil berhasil diperbarui.'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Petugas Baru',
            'username' => 'petugas-baru',
            'email' => 'petugas-baru@example.test',
        ]);
    }

    public function test_authenticated_user_can_upload_profile_photo(): void
    {
        Storage::fake('public');
        $role = Role::create(['name' => 'PETUGAS']);
        $user = User::factory()->create(['role_id' => $role->id, 'username' => 'petugas-photo']);

        $this->actingAs($user)
            ->put(route('profile.photo.update'), [
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'photo' => UploadedFile::fake()->image('profile.webp'),
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertNotNull($user->profile_photo_path);
        Storage::disk('public')->assertExists($user->profile_photo_path);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee(asset('storage/'.$user->profile_photo_path), false)
            ->assertSee('class="sidebar-user-photo"', false)
            ->assertSee('class="sidebar-user-card"', false);
    }

    public function test_profile_photo_must_use_an_allowed_image_format(): void
    {
        Storage::fake('public');
        $role = Role::create(['name' => 'PETUGAS']);
        $user = User::factory()->create(['role_id' => $role->id, 'username' => 'petugas-photo']);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.photo.update'), [
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'photo' => UploadedFile::fake()->create('profile.gif', 100, 'image/gif'),
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('photo');

        $this->assertNull($user->fresh()->profile_photo_path);
    }

    public function test_profile_photo_must_not_exceed_two_megabytes(): void
    {
        Storage::fake('public');
        $role = Role::create(['name' => 'PETUGAS']);
        $user = User::factory()->create(['role_id' => $role->id, 'username' => 'petugas-photo']);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.photo.update'), [
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'photo' => UploadedFile::fake()->image('profile.png')->size(2049),
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('photo');

        $this->assertNull($user->fresh()->profile_photo_path);
    }

    public function test_profile_username_spaces_are_normalized_to_dashes(): void
    {
        $role = Role::create(['name' => 'SUPER ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id, 'username' => 'superadmin']);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Administrator BSS',
                'username' => 'Administrator BSS',
                'email' => $user->email,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Administrator BSS',
            'username' => 'Administrator-BSS',
        ]);
    }

    public function test_password_change_requires_current_password(): void
    {
        $role = Role::create(['name' => 'PETUGAS']);
        $user = User::factory()->create(['role_id' => $role->id, 'username' => 'petugas-profile']);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'current_password' => 'wrong-password',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_user_can_change_own_password_after_confirming_current_password(): void
    {
        $role = Role::create(['name' => 'PETUGAS']);
        $user = User::factory()->create(['role_id' => $role->id, 'username' => 'petugas-profile']);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'current_password' => 'password',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('password-baru', $user->fresh()->password));
    }
}
