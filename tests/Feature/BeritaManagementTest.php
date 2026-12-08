<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BeritaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_only_show_published_news_that_has_reached_its_publish_date(): void
    {
        $published = Berita::query()->create([
            'judul' => 'Berita Dipublikasikan',
            'slug' => 'berita-dipublikasikan',
            'isi' => 'Isi berita untuk publik.',
            'gambar' => 'berita/published.jpg',
            'status' => 'publish',
            'tanggal_publish' => today()->toDateString(),
        ]);
        Berita::query()->create([
            'judul' => 'Berita Draft',
            'slug' => 'berita-draft',
            'isi' => 'Isi draft.',
            'status' => 'draft',
        ]);
        Berita::query()->create([
            'judul' => 'Berita Terjadwal',
            'slug' => 'berita-terjadwal',
            'isi' => 'Isi berita mendatang.',
            'status' => 'publish',
            'tanggal_publish' => today()->addDay()->toDateString(),
        ]);
        Berita::query()->create([
            'judul' => 'Berita Terkait',
            'slug' => 'berita-terkait',
            'isi' => 'Berita lain yang dipublikasikan.',
            'gambar' => 'berita/related.jpg',
            'status' => 'publish',
            'tanggal_publish' => today()->toDateString(),
        ]);

        $this->get(route('public.berita.index'))
            ->assertOk()
            ->assertSee('Berita Terkini')
            ->assertDontSee('Informasi terbaru mengenai kegiatan, program, dan perkembangan Kelurahan Bongki.')
            ->assertSee('Berita Dipublikasikan')
            ->assertDontSee('Berita Draft')
            ->assertDontSee('Berita Terjadwal')
            ->assertSee('news-card-title h-10', false)
            ->assertSee('text-justify text-xs leading-5', false);

        $this->get(route('public.berita.show', $published->slug))
            ->assertOk()
            ->assertSee('Isi berita untuk publik.')
            ->assertSee('text-justify text-sm leading-6', false)
            ->assertSee('Bagikan artikel ini:')
            ->assertSee('aria-label="Bagikan artikel melalui WhatsApp"', false)
            ->assertSee('aria-label="Bagikan artikel ke Instagram"', false)
            ->assertSee('aria-label="Bagikan artikel melalui Facebook"', false)
            ->assertSee('aria-label="Salin tautan artikel"', false)
            ->assertSee('Berita Terbaru')
            ->assertSee('flex items-center gap-3 rounded-xl', false)
            ->assertSee('news-latest-link group flex items-center', false)
            ->assertSee('group-hover:scale-105 group-focus-visible:scale-105', false)
            ->assertSee('news-latest-title mt-1 line-clamp-2 text-xs', false)
            ->assertSee('min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm', false)
            ->assertSee('lg:sticky lg:top-24 lg:self-start', false)
            ->assertSee('news-photo-lightbox', false)
            ->assertSee('news-photo-zoom-in', false)
            ->assertSee('Tutup foto');

        $this->get(route('public.berita.show', 'berita-draft'))->assertNotFound();
        $this->get(route('public.berita.show', 'berita-terjadwal'))->assertNotFound();
    }

    public function test_public_news_listing_keeps_all_news_available_without_an_eight_item_cap(): void
    {
        foreach (range(0, 9) as $index) {
            Berita::query()->create([
                'judul' => 'Berita Arsip '.$index,
                'slug' => 'berita-arsip-'.$index,
                'isi' => 'Isi berita arsip.',
                'status' => 'publish',
                'tanggal_publish' => today()->subDays($index)->toDateString(),
            ]);
        }

        $this->get(route('public.berita.index'))
            ->assertOk()
            ->assertSee('Berita Arsip 0')
            ->assertDontSee('Berita Arsip 9');

        $this->get(route('public.berita.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Berita Arsip 9');
    }

    public function test_admin_news_listing_orders_all_news_by_latest_publication_date(): void
    {
        Berita::query()->create([
            'judul' => 'Berita Lama',
            'slug' => 'berita-lama',
            'isi' => 'Isi berita lama.',
            'status' => 'draft',
            'tanggal_publish' => today()->subDays(2)->toDateString(),
        ]);
        Berita::query()->create([
            'judul' => 'Berita Terbaru',
            'slug' => 'berita-terbaru',
            'isi' => 'Isi berita terbaru.',
            'status' => 'publish',
            'tanggal_publish' => today()->toDateString(),
        ]);

        $this->actingAs($this->userWithRole('ADMIN'))
            ->get(route('admin.berita.index'))
            ->assertOk()
            ->assertSeeInOrder(['Berita Terbaru', 'Berita Lama']);
    }

    public function test_public_news_detail_shows_all_photos_with_lightbox_navigation(): void
    {
        $berita = Berita::query()->create([
            'judul' => 'Dokumentasi Kegiatan',
            'slug' => 'dokumentasi-kegiatan',
            'isi' => 'Isi dokumentasi.',
            'status' => 'publish',
            'tanggal_publish' => today()->toDateString(),
        ]);
        $berita->fotos()->createMany([
            ['path_file' => 'berita/foto-1.jpg', 'urutan' => 1],
            ['path_file' => 'berita/foto-2.jpg', 'urutan' => 2],
            ['path_file' => 'berita/foto-3.jpg', 'urutan' => 3],
        ]);

        $this->get(route('public.berita.show', $berita->slug))
            ->assertOk()
            ->assertSee('data-news-carousel', false)
            ->assertSee('data-carousel-slide', false)
            ->assertSee('data-carousel-previous', false)
            ->assertSee('data-carousel-next', false)
            ->assertSee('data-carousel-indicator="2"', false)
            ->assertSee('setInterval', false)
            ->assertSee('}, 5000)', false)
            ->assertSee('data-photo-index="0"', false)
            ->assertSee('data-photo-index="1"', false)
            ->assertSee('data-photo-index="2"', false)
            ->assertSee('news-photo-previous', false)
            ->assertSee('news-photo-next', false)
            ->assertSee('news-photo-close', false)
            ->assertSee('news-photo-zoom-in', false);
    }

    public function test_public_news_cards_rotate_through_all_article_photos_automatically(): void
    {
        $berita = Berita::query()->create([
            'judul' => 'Berita Dengan Banyak Foto',
            'slug' => 'berita-dengan-banyak-foto',
            'isi' => 'Isi berita.',
            'status' => 'publish',
            'tanggal_publish' => today()->toDateString(),
        ]);
        $berita->fotos()->createMany([
            ['path_file' => 'berita/kartu-1.jpg', 'urutan' => 1],
            ['path_file' => 'berita/kartu-2.jpg', 'urutan' => 2],
            ['path_file' => 'berita/kartu-3.jpg', 'urutan' => 3],
        ]);

        $this->get(route('public.berita.index'))
            ->assertOk()
            ->assertSee('news-card-carousel', false)
            ->assertSee('berita/kartu-1.jpg', false)
            ->assertSee('berita/kartu-2.jpg', false)
            ->assertSee('berita/kartu-3.jpg', false)
            ->assertSee('setInterval', false)
            ->assertSee('}, 5000)', false);
    }

    public function test_admin_can_create_update_and_delete_news_with_auditing_and_image_storage(): void
    {
        Storage::fake('public');
        $admin = $this->userWithRole('ADMIN');

        $this->actingAs($admin)
            ->get(route('admin.berita.index'))
            ->assertOk()
            ->assertSee('Data Berita')
            ->assertSee('Tanggal Publish');

        $this->actingAs($admin)
            ->get(route('admin.berita.create'))
            ->assertOk()
            ->assertSee('Tambah Berita')
            ->assertSee('name="isi"', false)
            ->assertSee('complaint-layout', false)
            ->assertSee('bg-[#078f83]', false)
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('id="bss-greeting-line"', false)
            ->assertSee('class="topbar-search"', false);

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'judul' => 'Kegiatan Kelurahan Bongki',
                'isi' => 'Informasi kegiatan.',
                'fotos' => [
                    UploadedFile::fake()->image('berita-1.jpg'),
                    UploadedFile::fake()->image('berita-2.jpg'),
                    UploadedFile::fake()->image('berita-3.jpg'),
                ],
                'status' => 'draft',
                'tanggal_publish' => today()->toDateString(),
            ])
            ->assertRedirect();

        $berita = Berita::query()->firstOrFail();
        $this->assertSame('kegiatan-kelurahan-bongki', $berita->slug);
        $previousPhotos = $berita->fotos()->pluck('path_file')->all();
        $this->assertCount(3, $previousPhotos);
        $this->assertSame($previousPhotos[0], $berita->gambar);
        foreach ($previousPhotos as $path) {
            Storage::disk('public')->assertExists($path);
        }
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'beritas',
            'record_id' => $berita->id,
            'action' => 'CREATE',
        ]);
        $this->actingAs($admin)
            ->get(route('admin.berita.show', $berita))
            ->assertOk()
            ->assertSee('Detail Berita')
            ->assertDontSee('lg:grid-cols-[minmax(0,0.95fr)_minmax(20rem,1.05fr)]', false)
            ->assertSee('grid items-start', false)
            ->assertSee('grid-cols-3', false)
            ->assertSee('aspect-[4/3]', false)
            ->assertSee('Kegiatan Kelurahan Bongki');

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $berita), [
                'judul' => 'Kegiatan Kelurahan Bongki Terbaru',
                'isi' => 'Informasi kegiatan terbaru.',
                'fotos' => [
                    UploadedFile::fake()->image('berita-terbaru-1.webp'),
                    UploadedFile::fake()->image('berita-terbaru-2.webp'),
                ],
                'status' => 'publish',
                'tanggal_publish' => today()->toDateString(),
            ])
            ->assertRedirect(route('admin.berita.show', $berita));

        $berita->refresh();
        $this->assertSame('publish', $berita->status);
        $this->assertSame('kegiatan-kelurahan-bongki-terbaru', $berita->slug);
        $currentPhotos = $berita->fotos()->pluck('path_file')->all();
        $this->assertCount(2, $currentPhotos);
        $this->assertSame($currentPhotos[0], $berita->gambar);
        $this->actingAs($admin)
            ->get(route('admin.berita.edit', $berita))
            ->assertOk()
            ->assertSee('Simpan Perubahan')
            ->assertSee('Kegiatan Kelurahan Bongki Terbaru');
        foreach ($previousPhotos as $path) {
            Storage::disk('public')->assertMissing($path);
        }
        foreach ($currentPhotos as $path) {
            Storage::disk('public')->assertExists($path);
        }
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'beritas',
            'record_id' => $berita->id,
            'action' => 'UPDATE',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $berita), [
                'judul' => 'Kegiatan Kelurahan Bongki Terbaru',
                'isi' => 'Informasi kegiatan terbaru.',
                'status' => 'publish',
                'tanggal_publish' => today()->toDateString(),
            ])
            ->assertRedirect(route('admin.berita.show', $berita));
        $this->assertSame($currentPhotos, $berita->fresh()->fotos()->pluck('path_file')->all());

        $this->actingAs($admin)
            ->delete(route('admin.berita.destroy', $berita))
            ->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseMissing('beritas', ['id' => $berita->id]);
        foreach ($currentPhotos as $path) {
            Storage::disk('public')->assertMissing($path);
        }
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'beritas',
            'record_id' => $berita->id,
            'action' => 'DELETE',
        ]);
    }

    public function test_admin_news_success_message_is_shown_only_once_after_saving(): void
    {
        $admin = $this->userWithRole('ADMIN');

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'judul' => 'Berita Alert Tunggal',
                'isi' => 'Isi berita untuk pengujian.',
                'status' => 'draft',
                'tanggal_publish' => today()->toDateString(),
            ])
            ->assertRedirect();

        $berita = Berita::query()->firstOrFail();
        $createdResponse = $this->actingAs($admin)
            ->get(route('admin.berita.show', $berita))
            ->assertOk();

        $this->assertSame(1, substr_count($createdResponse->getContent(), 'Berita berhasil ditambahkan.'));

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $berita), [
                'judul' => 'Berita Alert Tunggal Diperbarui',
                'isi' => 'Isi berita terbaru.',
                'status' => 'draft',
                'tanggal_publish' => today()->toDateString(),
            ])
            ->assertRedirect();

        $updatedResponse = $this->actingAs($admin)
            ->get(route('admin.berita.show', $berita))
            ->assertOk();

        $this->assertSame(1, substr_count($updatedResponse->getContent(), 'Berita berhasil diperbarui.'));
    }

    public function test_news_management_is_limited_to_admin_roles_and_valid_images(): void
    {
        $this->get(route('admin.berita.index'))->assertRedirect(route('login'));

        $staff = $this->userWithRole('PETUGAS');
        $this->actingAs($staff)
            ->get(route('admin.berita.index'))
            ->assertForbidden();

        $admin = $this->userWithRole('ADMIN');
        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'judul' => 'Berita dengan Gambar Tidak Valid',
                'isi' => 'Isi berita.',
                'fotos' => [UploadedFile::fake()->create('berita.pdf', 20, 'application/pdf')],
                'status' => 'draft',
            ])
            ->assertSessionHasErrors('fotos.0');

        $this->assertDatabaseCount('beritas', 0);

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'judul' => 'Berita dengan Empat Foto',
                'isi' => 'Isi berita.',
                'fotos' => [
                    UploadedFile::fake()->image('foto-1.jpg'),
                    UploadedFile::fake()->image('foto-2.jpg'),
                    UploadedFile::fake()->image('foto-3.jpg'),
                    UploadedFile::fake()->image('foto-4.jpg'),
                ],
                'status' => 'draft',
            ])
            ->assertSessionHasErrors('fotos');

        $this->assertDatabaseCount('beritas', 0);
    }

    private function userWithRole(string $role): User
    {
        $this->seed(RoleSeeder::class);

        return User::factory()->create([
            'role_id' => Role::query()->where('name', $role)->value('id'),
        ]);
    }
}
