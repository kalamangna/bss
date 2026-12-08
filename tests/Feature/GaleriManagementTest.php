<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GaleriManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_gallery_only_shows_active_documentation(): void
    {
        $active = Galeri::query()->create([
            'judul' => 'Kegiatan Aktif',
            'deskripsi' => 'Dokumentasi yang dipublikasikan.',
            'gambar' => 'galeri/kegiatan-aktif.jpg',
            'status' => 'aktif',
        ]);
        foreach ([
            'galeri/kegiatan-aktif.jpg',
            'galeri/kegiatan-aktif-2.jpg',
            'galeri/kegiatan-aktif-3.jpg',
        ] as $index => $path) {
            $active->fotos()->create([
                'path_file' => $path,
                'urutan' => $index + 1,
            ]);
        }
        $inactive = Galeri::query()->create([
            'judul' => 'Kegiatan Nonaktif',
            'gambar' => 'galeri/kegiatan-nonaktif.jpg',
            'status' => 'nonaktif',
        ]);
        $inactive->fotos()->create([
            'path_file' => 'galeri/kegiatan-nonaktif.jpg',
            'urutan' => 1,
        ]);

        $this->get(route('public.galeri'))
            ->assertOk()
            ->assertSee('Dokumentasi Kegiatan')
            ->assertSee(route('public.galeri'), false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('max-w-7xl', false)
            ->assertSee('Galeri')
            ->assertDontSee('Dokumentasi foto kegiatan, pelayanan, dan pembangunan di Kelurahan Bongki.')
            ->assertSee('Kegiatan Aktif')
            ->assertSee('/storage/galeri/kegiatan-aktif.jpg')
            ->assertSee('/storage/galeri/kegiatan-aktif-2.jpg')
            ->assertSee('/storage/galeri/kegiatan-aktif-3.jpg')
            ->assertSee('data-gallery-carousel', false)
            ->assertSee('setInterval', false)
            ->assertSee('}, 5000)', false)
            ->assertSee('id="gallery-photo-lightbox"', false)
            ->assertSee('class="gallery-photo-trigger', false)
            ->assertSee('aria-label="Foto sebelumnya"', false)
            ->assertSee('aria-label="Foto berikutnya"', false)
            ->assertSee('aria-label="Tutup foto"', false)
            ->assertSee('hover:text-red-300', false)
            ->assertSee('hover:bg-red-500/15', false)
            ->assertSee('bg-white/10', false)
            ->assertSee('h-9 w-9 items-center justify-center rounded-full', false)
            ->assertSee('aria-label="Perbesar foto"', false)
            ->assertSee('aria-label="Perkecil foto"', false)
            ->assertSee('aria-label="Atur ulang zoom"', false)
            ->assertSee('addEventListener(\'wheel\'', false)
            ->assertSee('gallery-photo-counter', false)
            ->assertSee('pointer-events-none absolute inset-x-0 bottom-0', false)
            ->assertSee('document.body.appendChild(lightbox)', false)
            ->assertDontSee('Kegiatan Nonaktif')
            ->assertDontSee('/storage/galeri/kegiatan-nonaktif.jpg');
    }

    public function test_admin_can_create_update_and_delete_gallery_documentation(): void
    {
        Storage::fake('public');
        $user = $this->userWithRole('ADMIN');

        $this->actingAs($user)
            ->get(route('admin.galeri.index'))
            ->assertOk()
            ->assertSee('Data Galeri')
            ->assertDontSee('tracking-[0.14em] text-emerald-700">Website Publik</p>')
            ->assertSee('Informasi Dokumentasi</th>', false)
            ->assertSee('px-4 py-3 text-center">Dibuat pada</th>', false);

        $this->actingAs($user)
            ->get(route('admin.galeri.create'))
            ->assertOk()
            ->assertSee('Tambah Galeri')
            ->assertSee('Tambahkan dokumentasi kegiatan Kelurahan Bongki.')
            ->assertSee(route('admin.galeri.index'), false)
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('id="bss-greeting-line"', false)
            ->assertSee('id="bss-sidebar-toggle"', false)
            ->assertSee('id="bss-display-settings-toggle"', false)
            ->assertSee('bss-glass-layout', false)
            ->assertSee('complaint-layout', false)
            ->assertSee('class="admin-glass-page"', false);

        $this->actingAs($user)
            ->post(route('admin.galeri.store'), [
                'judul' => 'Kerja Bakti Lingkungan',
                'deskripsi' => 'Warga bersama-sama membersihkan lingkungan.',
                'fotos' => [
                    UploadedFile::fake()->image('kerja-bakti-1.jpg'),
                    UploadedFile::fake()->image('kerja-bakti-2.jpg'),
                    UploadedFile::fake()->image('kerja-bakti-3.jpg'),
                ],
                'status' => 'aktif',
            ])
            ->assertRedirect(route('admin.galeri.index'));

        $this->actingAs($user)
            ->get(route('admin.galeri.index'))
            ->assertOk()
            ->assertSee('galeri-action-delete', false)
            ->assertSee('stroke="#ffffff"', false)
            ->assertSee('aria-label="Hapus Kerja Bakti Lingkungan"', false);

        $galeri = Galeri::query()->firstOrFail();
        $previousPhotos = $galeri->fotos()->pluck('path_file')->all();
        $this->assertCount(3, $previousPhotos);
        foreach ($previousPhotos as $photoPath) {
            Storage::disk('public')->assertExists($photoPath);
        }
        $this->assertSame($previousPhotos[0], $galeri->gambar);
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'galeris',
            'record_id' => $galeri->id,
            'action' => 'CREATE',
        ]);

        $this->actingAs($user)
            ->put(route('admin.galeri.update', $galeri), [
                'judul' => 'Kerja Bakti Warga',
                'deskripsi' => '',
                'fotos' => [
                    UploadedFile::fake()->image('kerja-bakti-baru-1.png'),
                    UploadedFile::fake()->image('kerja-bakti-baru-2.png'),
                ],
                'status' => 'nonaktif',
            ])
            ->assertRedirect(route('admin.galeri.show', $galeri));

        $galeri->refresh();
        $this->assertSame('Kerja Bakti Warga', $galeri->judul);
        $this->assertSame('nonaktif', $galeri->status);
        $currentPhotos = $galeri->fotos()->pluck('path_file')->all();
        $this->assertCount(2, $currentPhotos);
        $this->assertSame($currentPhotos[0], $galeri->gambar);
        foreach ($previousPhotos as $photoPath) {
            Storage::disk('public')->assertMissing($photoPath);
        }
        foreach ($currentPhotos as $photoPath) {
            Storage::disk('public')->assertExists($photoPath);
        }
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'galeris',
            'record_id' => $galeri->id,
            'action' => 'UPDATE',
        ]);

        $this->actingAs($user)
            ->put(route('admin.galeri.update', $galeri), [
                'judul' => 'Kerja Bakti Warga Diperbarui',
                'deskripsi' => '',
                'status' => 'nonaktif',
            ])
            ->assertRedirect(route('admin.galeri.show', $galeri));

        $this->assertCount(2, $galeri->fresh()->fotos);
        $currentPhotos = $galeri->fotos()->pluck('path_file')->all();
        $this->actingAs($user)
            ->delete(route('admin.galeri.destroy', $galeri))
            ->assertRedirect(route('admin.galeri.index'));

        $this->assertDatabaseMissing('galeris', ['id' => $galeri->id]);
        $this->assertDatabaseMissing('galeri_fotos', ['galeri_id' => $galeri->id]);
        foreach ($currentPhotos as $photoPath) {
            Storage::disk('public')->assertMissing($photoPath);
        }
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'galeris',
            'record_id' => $galeri->id,
            'action' => 'DELETE',
        ]);
    }

    public function test_gallery_management_requires_permission_and_valid_image_upload(): void
    {
        $this->get(route('admin.galeri.index'))
            ->assertRedirect(route('login'));

        $staff = $this->userWithRole('PETUGAS');
        $this->actingAs($staff)
            ->get(route('admin.galeri.index'))
            ->assertForbidden();

        $admin = $this->userWithRole('ADMIN');
        $this->actingAs($admin)
            ->post(route('admin.galeri.store'), [
                'judul' => 'Foto Tidak Valid',
                'fotos' => [UploadedFile::fake()->create('dokumen.pdf', 20, 'application/pdf')],
                'status' => 'aktif',
            ])
            ->assertSessionHasErrors('fotos.0');

        $this->assertDatabaseCount('galeris', 0);

        $this->actingAs($admin)
            ->post(route('admin.galeri.store'), [
                'judul' => 'Terlalu Banyak Foto',
                'fotos' => [
                    UploadedFile::fake()->image('foto-1.jpg'),
                    UploadedFile::fake()->image('foto-2.jpg'),
                    UploadedFile::fake()->image('foto-3.jpg'),
                    UploadedFile::fake()->image('foto-4.jpg'),
                ],
                'status' => 'aktif',
            ])
            ->assertSessionHasErrors('fotos');

        $this->assertDatabaseCount('galeris', 0);
    }

    private function userWithRole(string $role): User
    {
        $this->seed(RoleSeeder::class);

        return User::factory()->create([
            'role_id' => Role::query()->where('name', $role)->value('id'),
        ]);
    }
}
