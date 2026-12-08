<?php

namespace Tests\Feature;

use App\Models\Pengumuman;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengumumanManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_only_lists_published_announcements_that_have_reached_their_publish_date(): void
    {
        $published = Pengumuman::query()->create([
            'judul' => 'Pengumuman Dipublikasikan',
            'slug' => 'pengumuman-dipublikasikan',
            'isi' => 'Informasi resmi untuk warga.',
            'gambar' => 'pengumuman/published.jpg',
            'status' => 'publish',
            'tanggal_publish' => today()->toDateString(),
        ]);
        Pengumuman::query()->create([
            'judul' => 'Pengumuman Draft',
            'slug' => 'pengumuman-draft',
            'isi' => 'Belum boleh tampil.',
            'status' => 'draft',
        ]);
        Pengumuman::query()->create([
            'judul' => 'Pengumuman Terjadwal',
            'slug' => 'pengumuman-terjadwal',
            'isi' => 'Tayang nanti.',
            'status' => 'publish',
            'tanggal_publish' => today()->addDay()->toDateString(),
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Pengumuman Dipublikasikan')
            ->assertSee('news-card-title h-10', false)
            ->assertSeeInOrder(['id="peta-penduduk"', 'id="pengumuman"'], false)
            ->assertDontSee('Informasi resmi Pemerintah Kelurahan Bongki.')
            ->assertDontSee('Pengumuman Draft')
            ->assertDontSee('Pengumuman Terjadwal');

        $this->get(route('public.pengumuman.show', $published->slug))
            ->assertOk()
            ->assertSee('Informasi resmi untuk warga.')
            ->assertSee('aria-label="Breadcrumb"', false)
            ->assertSee('data-photo-src="/storage/', false)
            ->assertSee('Bagikan pengumuman ini:')
            ->assertSee('aria-label="Bagikan pengumuman melalui WhatsApp"', false)
            ->assertSee('Pengumuman Terbaru');

        $this->get(route('public.pengumuman.show', 'pengumuman-draft'))->assertNotFound();
        $this->get(route('public.pengumuman.show', 'pengumuman-terjadwal'))->assertNotFound();
    }

    public function test_admin_can_manage_announcements_and_changes_are_audited(): void
    {
        Storage::fake('public');
        $admin = $this->userWithRole('ADMIN');

        $this->actingAs($admin)
            ->get(route('admin.pengumuman.create'))
            ->assertOk()
            ->assertSee('Tambah Pengumuman')
            ->assertSee('name="judul"', false);

        $response = $this->actingAs($admin)->post(route('admin.pengumuman.store'), [
            'judul' => 'Pengumuman Layanan Baru',
            'isi' => 'Layanan dibuka untuk warga.',
            'gambar' => UploadedFile::fake()->image('pengumuman.jpg'),
            'status' => 'publish',
            'tanggal_publish' => today()->toDateString(),
        ]);

        $pengumuman = Pengumuman::query()->where('judul', 'Pengumuman Layanan Baru')->firstOrFail();
        $response->assertRedirect(route('admin.pengumuman.show', $pengumuman));
        $this->assertSame('pengumuman-layanan-baru', $pengumuman->slug);
        $this->assertTrue(Storage::disk('public')->exists($pengumuman->gambar));
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'pengumuman',
            'record_id' => $pengumuman->id,
            'action' => 'CREATE',
        ]);

        $this->actingAs($admin)->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertSee('Pengumuman Layanan Baru')
            ->assertSee('Tambah Pengumuman')
            ->assertSee('complaint-layout', false)
            ->assertSee('Informasi Pengumuman')
            ->assertSee('text-center', false)
            ->assertSee('px-4 py-3', false);
        $this->actingAs($admin)->get(route('admin.pengumuman.show', $pengumuman))
            ->assertOk()
            ->assertSee('<div class="pt-3">', false)
            ->assertDontSee(route('admin.pengumuman.edit', $pengumuman));

        $this->actingAs($admin)->put(route('admin.pengumuman.update', $pengumuman), [
            'judul' => 'Pengumuman Layanan Diperbarui',
            'isi' => 'Jadwal layanan diperbarui.',
            'status' => 'draft',
            'tanggal_publish' => null,
        ])->assertRedirect(route('admin.pengumuman.show', $pengumuman));

        $this->assertDatabaseHas('pengumuman', [
            'id' => $pengumuman->id,
            'judul' => 'Pengumuman Layanan Diperbarui',
            'status' => 'draft',
            'gambar' => $pengumuman->gambar,
        ]);
        $this->assertTrue(Storage::disk('public')->exists($pengumuman->gambar));

        $this->actingAs($admin)->delete(route('admin.pengumuman.destroy', $pengumuman))
            ->assertRedirect(route('admin.pengumuman.index'));
        $this->assertDatabaseMissing('pengumuman', ['id' => $pengumuman->id]);
        $this->assertFalse(Storage::disk('public')->exists($pengumuman->gambar));
    }

    public function test_announcement_management_requires_admin_permission_and_valid_image(): void
    {
        $this->get(route('admin.pengumuman.index'))->assertRedirect(route('login'));

        $staff = $this->userWithRole('PETUGAS');
        $this->actingAs($staff)->get(route('admin.pengumuman.index'))->assertForbidden();

        $admin = $this->userWithRole('ADMIN');
        $this->actingAs($admin)->post(route('admin.pengumuman.store'), [
            'judul' => 'Pengumuman dengan gambar tidak valid',
            'isi' => 'Isi pengumuman.',
            'gambar' => UploadedFile::fake()->create('pengumuman.pdf', 20, 'application/pdf'),
            'status' => 'draft',
        ])->assertSessionHasErrors('gambar');

        $this->assertDatabaseCount('pengumuman', 0);
    }

    private function userWithRole(string $role): User
    {
        $this->seed(RoleSeeder::class);

        return User::factory()->create([
            'role_id' => Role::query()->where('name', $role)->value('id'),
        ]);
    }
}