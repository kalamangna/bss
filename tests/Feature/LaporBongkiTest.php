<?php

namespace Tests\Feature;

use App\Models\LaporBongki;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporBongkiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_nav_has_lapor_bongki_and_form_is_available(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Lapor Bongki')
            ->assertSee(route('public.lapor-bongki.index'));

        $this->get(route('public.lapor-bongki.index'))
            ->assertOk()
            ->assertSeeInOrder(['Sampaikan Pengaduan,', 'Keluhan, dan Aspirasi Anda'])
            ->assertSee('Jenis Pengaduan')
            ->assertSee('Cara Menyampaikan Pengaduan')
            ->assertSee('Formulir Pengaduan')
            ->assertSee('name="nik_pelapor"', false)
            ->assertSee('name="foto"', false)
            ->assertSee('Cek Status Pengaduan')
            ->assertSee('data-complaint-category="Jalan Rusak"', false)
            ->assertSee('Lainnya')
            ->assertSee(asset('images/illustrations/pengaduan.png'));

        $this->get(route('public.lapor-bongki.status'))
            ->assertOk()
            ->assertSee('Cek Status Laporan');
    }

    public function test_public_report_is_created_with_private_photo_and_can_be_tracked(): void
    {
        Storage::fake('private_uploads');
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create(['role_id' => Role::query()->where('name', 'ADMIN')->value('id')]);

        $this->post(route('public.lapor-bongki.store'), [
            ...$this->validReport(),
            'foto' => UploadedFile::fake()->image('bukti.jpg', 10, 10),
        ])->assertRedirect(route('public.lapor-bongki.submitted'));

        $report = LaporBongki::query()->with('histories')->firstOrFail();
        $submission = session('lapor_bongki_submission');
        $trackingCode = $submission['kode'];

        $this->assertMatchesRegularExpression('/^LB-\d{8}-[A-Z0-9]{10}$/', $trackingCode);
        $this->assertSame(hash('sha256', $trackingCode), $report->kode_pelacakan_hash);
        $this->assertSame($trackingCode, $report->kode_laporan);
        $this->assertNotSame($trackingCode, \Illuminate\Support\Facades\DB::table('lapor_bongki')->value('kode_laporan'));
        $this->assertNotSame($trackingCode, $report->kode_pelacakan_hash);
        $this->assertSame('MENUNGGU', $report->status);
        $this->assertCount(1, $report->histories);
        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $admin->id,
            'title' => 'Laporan Lapor Bongki baru',
        ]);
        Storage::disk('private_uploads')->assertExists($report->foto_path);
        $this->assertStringNotContainsString('public/', $report->foto_path);
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'lapor_bongki',
            'record_id' => $report->id,
            'action' => 'CREATE',
        ]);

        $this->get(route('public.lapor-bongki.submitted'))
            ->assertOk()
            ->assertSee($trackingCode);

        $this->from(route('public.lapor-bongki.status'))
            ->post(route('public.lapor-bongki.status.check'), ['kode' => 'kode-salah'])
            ->assertRedirect(route('public.lapor-bongki.status'))
            ->assertSessionHasErrors('kode');

        $this->post(route('public.lapor-bongki.status.check'), ['kode' => strtolower($trackingCode)])
            ->assertOk()
            ->assertSee('Menunggu Verifikasi')
            ->assertSee('Jalan Rusak')
            ->assertSee('Jalan Persatuan')
            ->assertSee('Laporan berhasil diterima')
            ->assertDontSee('Warga Uji')
            ->assertDontSee('7301010101010001')
            ->assertDontSee('Jangan tampilkan');

        $this->actingAs($admin)
            ->get(route('lapor-bongki-admin.index'))
            ->assertOk()
            ->assertSee('complaint-layout', false)
            ->assertSee('admin-glass-page', false)
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('aria-label="1 pemberitahuan belum dibaca"', false)
            ->assertSee(route('lapor-bongki-admin.index', ['status' => 'MENUNGGU']), false)
            ->assertSee('Lapor Bongki')
            ->assertSee('admin-glass-card-grid grid gap-4', false)
            ->assertSee('lapor-status-card flex items-center', false)
            ->assertSee('Kode Laporan')
            ->assertSee('Catatan Petugas')
            ->assertSee($trackingCode)
            ->assertSee('Cari kode laporan, nama pelapor, atau uraian...')
            ->assertSee('Ringkasan status laporan')
            ->assertSee('Menunggu')
            ->assertSee('Diproses')
            ->assertSee('Selesai')
            ->assertSee('Ditolak')
            ->assertSee('class="lapor-admin-filter-field', false)
            ->assertSee('<table class="min-w-[980px] text-center text-xs">', false)
            ->assertDontSee('Laporan berhasil diterima');

        $this->get(route('lapor-bongki-admin.index', ['search' => $trackingCode]))
            ->assertOk()
            ->assertSee($trackingCode)
            ->assertDontSee('Laporan berhasil diterima');

        $this->get(route('lapor-bongki-admin.show', $report))
            ->assertOk()
            ->assertSee('complaint-layout', false)
            ->assertSee('admin-glass-page', false)
            ->assertSee('Detail Pengaduan')
            ->assertSee('Informasi Pengaduan')
            ->assertSee('Uraian Pengaduan')
            ->assertSee('Penanganan')
            ->assertSee('Foto Bukti')
            ->assertSee($trackingCode)
            ->assertSee(route('lapor-bongki-admin.photo.preview', $report), false)
            ->assertSee($report->created_at->locale('id')->translatedFormat('d F Y H:i'))
            ->assertSee('class="lapor-admin-field', false)
            ->assertSee('Unduh foto bukti');

        $this->get(route('lapor-bongki-admin.photo.preview', $report))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('Content-Disposition', 'inline');
    }

    public function test_report_validation_rejects_malformed_nik_and_invalid_category(): void
    {
        $this->from(route('public.lapor-bongki.index'))
            ->post(route('public.lapor-bongki.store'), [
                ...$this->validReport(),
                'nik_pelapor' => '123',
                'kategori' => 'Kategori tidak dikenal',
            ])
            ->assertRedirect(route('public.lapor-bongki.index'))
            ->assertSessionHasErrors(['nik_pelapor', 'kategori']);

        $this->assertDatabaseCount('lapor_bongki', 0);
    }

    public function test_staff_can_update_status_and_public_history_but_final_status_cannot_be_reopened(): void
    {
        $this->seed(RoleSeeder::class);
        $staff = User::factory()->create(['role_id' => Role::query()->where('name', 'PETUGAS')->value('id')]);
        $report = $this->createReport();

        $this->actingAs($staff)
            ->post(route('lapor-bongki-admin.update', $report), [
                'status' => 'DIPROSES',
                'catatan_publik' => 'Petugas telah menerima laporan ini.',
                'catatan_internal' => 'Koordinasikan dengan bagian teknis.',
            ])
            ->assertRedirect(route('lapor-bongki-admin.show', $report))
            ->assertSessionHas('success');

        $report->refresh();
        $this->assertSame('DIPROSES', $report->status);
        $this->assertSame('Koordinasikan dengan bagian teknis.', $report->catatan_internal);
        $this->assertDatabaseHas('lapor_bongki_histories', [
            'lapor_bongki_id' => $report->id,
            'status_sebelumnya' => 'MENUNGGU',
            'status' => 'DIPROSES',
            'catatan_publik' => 'Petugas telah menerima laporan ini.',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $staff->id,
            'table_name' => 'lapor_bongki',
            'record_id' => $report->id,
        ]);

        $this->post(route('lapor-bongki-admin.update', $report), [
            'status' => 'SELESAI',
            'catatan_publik' => 'Laporan telah selesai ditangani.',
            'catatan_internal' => 'Koordinasikan dengan bagian teknis.',
        ])->assertRedirect(route('lapor-bongki-admin.show', $report));

        $this->post(route('lapor-bongki-admin.update', $report), [
            'status' => 'DIPROSES',
            'catatan_internal' => 'Catatan tetap internal.',
        ])->assertSessionHasErrors('status');

        $this->post(route('public.lapor-bongki.status.check'), ['kode' => 'LB-CODE-TEST'])
            ->assertOk()
            ->assertSee('Laporan telah selesai ditangani.')
            ->assertDontSee('Koordinasikan dengan bagian teknis.')
            ->assertDontSee('Warga Uji')
            ->assertDontSee('7301010101010001')
            ->assertDontSee('081234567890')
            ->assertDontSee('Alamat rumah warga');

        $this->assertSame('SELESAI', $report->fresh()->status);
    }

    public function test_only_users_with_complaint_permissions_can_access_admin_workflow(): void
    {
        $this->seed(RoleSeeder::class);
        $report = $this->createReport();
        $leader = User::factory()->create(['role_id' => Role::query()->where('name', 'PIMPINAN')->value('id')]);
        $this->actingAs($leader)
            ->get(route('lapor-bongki-admin.index'))
            ->assertOk()
            ->assertSee('Lapor Bongki');

        $this->actingAs($leader)
            ->post(route('lapor-bongki-admin.update', $report), [
                'status' => 'DIPROSES',
            ])
            ->assertForbidden();
    }

    private function validReport(): array
    {
        return [
            'nama_pelapor' => 'Warga Uji',
            'nik_pelapor' => '7301010101010001',
            'nomor_telepon' => '081234567890',
            'alamat_pelapor' => 'Alamat rumah warga',
            'kategori' => 'Jalan Rusak',
            'lokasi' => 'Jalan Persatuan RT 02',
            'uraian' => 'Ada kerusakan jalan yang perlu ditangani.',
        ];
    }

    private function createReport(): LaporBongki
    {
        return LaporBongki::query()->create([
            ...$this->validReport(),
            'kode_pelacakan_hash' => hash('sha256', 'LB-CODE-TEST'),
            'status' => 'MENUNGGU',
        ]);
    }
}
