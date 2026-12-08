<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_update_settings(): void
    {
        $role = Role::create(['name' => 'SUPER ADMIN']);
        $permission = Permission::create(['name' => 'settings.manage']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)->put('/pengaturan', ['site_name' => 'BSS Test', 'default_import_source' => 'Excel'])->assertRedirect('/pengaturan');
        $this->assertDatabaseHas('settings', ['key' => 'site_name', 'value' => 'BSS Test']);
    }

    public function test_authorized_user_can_read_notification(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $permission = Permission::create(['name' => 'notifications.view']);
        $role->permissions()->attach($permission);
        $user = User::factory()->create(['role_id' => $role->id]);
        $notification = SystemNotification::create([
            'user_id' => $user->id,
            'title' => 'Permohonan layanan baru',
            'message' => 'Pesan',
            'action_url' => '/persuratan',
        ]);

        $this->actingAs($user)->get('/notifikasi')
            ->assertOk()
            ->assertSee('id="bss-greeting-line"', false)
            ->assertSee('Pesan')
            ->assertSee('notification-toggle')
            ->assertSee('Pemberitahuan')
            ->assertSee('admin-glass-page', false)
            ->assertSee('complaint-layout', false)
            ->assertSee('w-full overflow-hidden rounded-2xl', false)
            ->assertSee('bg-emerald-600', false)
            ->assertSee('Belum dibaca')
            ->assertSee('Lihat detail')
            ->assertSee('/persuratan')
            ->assertSee(now()->locale('id')->translatedFormat('Y'));
        $this->actingAs($user)->post('/notifikasi/'.$notification->id.'/read')->assertRedirect('/notifikasi');
        $this->assertNotNull($notification->fresh()->read_at);
    }
}
