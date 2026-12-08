<?php

namespace Tests\Feature;

use App\Models\ArsipDokumen;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArsipDokumenTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_and_manage_private_archive_files(): void
    {
        Storage::fake('private_archives');
        $admin = $this->userWithRole('ADMIN');

        $this->actingAs($admin)
            ->post(route('dokumen.store'), [
                'judul' => 'Surat Keputusan Pengangkatan',
                'jenis' => 'Surat Keputusan',
                'nomor' => '12/SK/2026',
                'tahun' => now()->year,
                'file' => UploadedFile::fake()->createWithContent('sk-pengangkatan.pdf', '%PDF-1.4 archive'),
            ])
            ->assertRedirect(route('dokumen.index'))
            ->assertSessionHas('success');

        $archive = ArsipDokumen::query()->firstOrFail();
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('private_archives');
        self::assertFileExists($disk->path($archive->path_file));
        $this->assertSame($admin->id, $archive->uploaded_by);
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'arsip_dokumen',
            'record_id' => $archive->id,
            'action' => 'CREATE',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('dokumen.index', [
                'judul' => 'Pengangkatan',
                'jenis' => 'Surat Keputusan',
                'nomor' => '12/SK',
                'tahun' => now()->year,
            ]))
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('id="bss-greeting-line"', false)
            ->assertSee('class="topbar-search"', false)
            ->assertSee('complaint-layout', false)
            ->assertSee('Surat Keputusan Pengangkatan')
            ->assertSee('12/SK/2026')
            ->assertSee(route('dokumen.preview', $archive), false)
            ->assertSee(route('dokumen.download', $archive), false);
        $response->assertSee(route('dokumen.destroy', $archive), false);

        $this->actingAs($admin)
            ->get(route('dokumen.preview', $archive))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline');

        $this->actingAs($admin)
            ->get(route('dokumen.download', $archive))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename=sk-pengangkatan.pdf');

        $this->actingAs($admin)
            ->delete(route('dokumen.destroy', $archive))
            ->assertRedirect(route('dokumen.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('arsip_dokumen', ['id' => $archive->id]);
        $disk->assertMissing($archive->path_file);
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'arsip_dokumen',
            'record_id' => $archive->id,
            'action' => 'DELETE',
        ]);
    }

    public function test_archive_upload_rejects_invalid_files_and_pimpinan_cannot_upload(): void
    {
        Storage::fake('private_archives');
        $admin = $this->userWithRole('ADMIN');

        $this->actingAs($admin)
            ->from(route('dokumen.index'))
            ->post(route('dokumen.store'), [
                'judul' => 'File Tidak Diizinkan',
                'jenis' => 'Surat Keputusan',
                'tahun' => now()->year,
                'file' => UploadedFile::fake()->create('script.php', 5, 'application/x-php'),
            ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('arsip_dokumen', 0);

        $leader = $this->userWithRole('PIMPINAN');
        $this->actingAs($leader)
            ->get(route('dokumen.index'))
            ->assertOk()
            ->assertDontSee('name="file"', false);

        $this->actingAs($leader)
            ->post(route('dokumen.store'), [
                'judul' => 'SK Tidak Diizinkan',
                'jenis' => 'Surat Keputusan',
                'tahun' => now()->year,
                'file' => UploadedFile::fake()->createWithContent('sk.pdf', '%PDF-1.4'),
            ])
            ->assertForbidden();

        $archive = ArsipDokumen::query()->create([
            'judul' => 'Arsip Pimpinan',
            'jenis' => 'Surat',
            'tahun' => now()->year,
            'nama_file' => 'arsip.pdf',
            'path_file' => 'arsip-dokumen/arsip.pdf',
            'mime_type' => 'application/pdf',
            'ukuran_file' => 12,
            'uploaded_by' => $admin->id,
        ]);
        Storage::disk('private_archives')->put($archive->path_file, '%PDF-1.4');

        $this->actingAs($leader)
            ->delete(route('dokumen.destroy', $archive))
            ->assertForbidden();

        $this->assertDatabaseHas('arsip_dokumen', ['id' => $archive->id]);
        Storage::disk('private_archives')->assertExists($archive->path_file);
    }

    public function test_archive_download_and_preview_require_authentication_and_preview_is_limited_to_safe_types(): void
    {
        Storage::fake('private_archives');
        $this->get(route('dokumen.index'))->assertRedirect(route('login'));

        $admin = $this->userWithRole('ADMIN');
        $archive = ArsipDokumen::query()->create([
            'judul' => 'Dokumen Word',
            'jenis' => 'Surat',
            'tahun' => now()->year,
            'nama_file' => 'surat.docx',
            'path_file' => 'arsip-dokumen/surat.docx',
            'mime_type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'ukuran_file' => 12,
            'uploaded_by' => $admin->id,
        ]);
        Storage::disk('private_archives')->put($archive->path_file, 'private document');

        $this->actingAs($admin)
            ->get(route('dokumen.preview', $archive))
            ->assertNotFound();

        $this->actingAs($admin)
            ->get(route('dokumen.download', $archive))
            ->assertOk();
    }

    private function userWithRole(string $role): User
    {
        $this->seed(RoleSeeder::class);

        return User::factory()->create([
            'role_id' => Role::query()->where('name', $role)->value('id'),
        ]);
    }
}
