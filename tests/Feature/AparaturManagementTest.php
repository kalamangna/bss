<?php

namespace Tests\Feature;

use App\Models\Aparatur;
use App\Models\Jabatan;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\AparaturSeeder;
use Database\Seeders\JabatanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AparaturManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_jabatan_aparatur_and_upload_a_photo(): void
    {
        Storage::fake('public');
        $user = $this->userWithRole('ADMIN');

        $this->actingAs($user)
            ->post('/jabatan', [
                'nama' => 'Lurah',
                'parent_id' => '',
                'urutan' => 1,
                'status_aktif' => 1,
            ])
            ->assertRedirect('/jabatan');

        $jabatan = Jabatan::query()->where('nama', 'Lurah')->firstOrFail();

        $this->actingAs($user)
            ->post('/aparatur', [
                'nama_lengkap' => 'Nama Pejabat Uji',
                'nip' => '19800101 202001 1 001',
                'tempat_lahir' => 'Sinjai',
                'tanggal_lahir' => '1980-01-01',
                'agama' => 'Islam',
                'pendidikan_terakhir' => 'S1',
                'pangkat_golongan' => 'Penata (III/c)',
                'nomor_sk_pengangkatan' => '800/001/2020',
                'nomor_sk_pemberhentian' => null,
                'jabatan_id' => $jabatan->id,
                'foto' => UploadedFile::fake()->image('pejabat.jpg'),
                'urutan' => 1,
                'status_aktif' => 1,
            ])
            ->assertRedirect('/aparatur');

        $aparatur = Aparatur::query()->firstOrFail();

        $this->assertDatabaseHas('aparatur', [
            'id' => $aparatur->id,
            'nama_lengkap' => 'Nama Pejabat Uji',
            'nip' => '19800101 202001 1 001',
            'tempat_lahir' => 'Sinjai',
            'tanggal_lahir' => '1980-01-01 00:00:00',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'S1',
            'pangkat_golongan' => 'Penata (III/c)',
            'nomor_sk_pengangkatan' => '800/001/2020',
            'jabatan_id' => $jabatan->id,
            'status_aktif' => true,
        ]);
        Storage::disk('public')->assertExists($aparatur->foto_path);
        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'jabatans',
            'record_id' => $jabatan->id,
            'action' => 'CREATE',
        ]);
    }

    public function test_jabatan_hierarchy_rejects_a_circular_parent(): void
    {
        $user = $this->userWithRole('ADMIN');
        $root = Jabatan::create(['nama' => 'Lurah', 'urutan' => 1, 'status_aktif' => true]);
        $child = Jabatan::create(['nama' => 'Sekretaris', 'parent_id' => $root->id, 'urutan' => 1, 'status_aktif' => true]);

        $this->actingAs($user)
            ->put('/jabatan/'.$root->id, [
                'nama' => 'Lurah',
                'parent_id' => $child->id,
                'urutan' => 1,
                'status_aktif' => 1,
            ])
            ->assertSessionHasErrors('parent_id');

        $this->assertDatabaseHas('jabatans', [
            'id' => $root->id,
            'parent_id' => null,
        ]);
    }

    public function test_admin_can_open_jabatan_and_aparatur_forms(): void
    {
        $user = $this->userWithRole('ADMIN');
        $jabatan = Jabatan::create(['nama' => 'Lurah', 'urutan' => 1, 'status_aktif' => true]);
        $aparatur = Aparatur::create([
            'nama_lengkap' => 'Pejabat Uji',
            'jabatan_id' => $jabatan->id,
            'foto_path' => 'aparatur/pejabat-uji.jpg',
            'urutan' => 1,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)->get('/jabatan/create')->assertOk()->assertSee('Tambah Jabatan');
        $this->actingAs($user)->get('/jabatan/'.$jabatan->id.'/edit')->assertOk()->assertSee('Lurah');
        $this->actingAs($user)
            ->get('/jabatan/'.$jabatan->id)
            ->assertOk()
            ->assertSee('Detail Jabatan')
            ->assertSee('Informasi Jabatan')
            ->assertSee('Kembali')
            ->assertSee('Edit')
            ->assertSee('Hapus');
        $this->actingAs($user)
            ->get('/aparatur/create')
            ->assertOk()
            ->assertSee('Tambah Aparatur')
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="aparatur-page', false)
            ->assertSee('class="aparatur-card', false);
        $this->actingAs($user)
            ->get('/aparatur/'.$aparatur->id.'/edit')
            ->assertOk()
            ->assertSee('Identitas Kepegawaian')
            ->assertSee('name="tempat_lahir"', false)
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('name="tanggal_lahir"', false)
            ->assertSee('name="nomor_sk_pengangkatan"', false)
            ->assertSee('Pejabat Uji');
        $this->actingAs($user)
            ->get('/aparatur/'.$aparatur->id)
            ->assertOk()
            ->assertSee('Profil Aparatur')
            ->assertSee('class="aparatur-page', false)
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('Identitas Kepegawaian')
            ->assertSee('Tempat Lahir')
            ->assertSee('Tanggal Lahir')
            ->assertSee('Nomor Keputusan Pemberhentian')
            ->assertSee('Hapus')
            ->assertSee('src="/storage/aparatur/', false);
    }

    public function test_jabatan_table_centers_values_and_only_shows_detail_action(): void
    {
        $user = $this->userWithRole('ADMIN');
        $jabatan = Jabatan::create(['nama' => 'Lurah', 'urutan' => 1, 'status_aktif' => true]);

        $this->actingAs($user)
            ->get('/jabatan')
            ->assertOk()
            ->assertSee('text-center', false)
            ->assertSee('Lihat detail')
            ->assertSee(route('jabatan.show', $jabatan), false)
            ->assertDontSee(route('jabatan.edit', $jabatan), false)
            ->assertDontSee('>Hapus</button>', false);
    }

    public function test_admin_can_update_aparatur_identity_details(): void
    {
        $user = $this->userWithRole('ADMIN');
        $jabatan = Jabatan::create(['nama' => 'Lurah', 'urutan' => 1, 'status_aktif' => true]);
        $aparatur = Aparatur::create([
            'nama_lengkap' => 'Pejabat Sebelum',
            'jabatan_id' => $jabatan->id,
            'urutan' => 1,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->put('/aparatur/'.$aparatur->id, [
                'nama_lengkap' => 'Pejabat Sesudah',
                'nip' => '19800101 202001 1 001',
                'tempat_lahir' => 'Sinjai',
                'tanggal_lahir' => '1980-01-01',
                'agama' => 'Islam',
                'pendidikan_terakhir' => 'S1',
                'pangkat_golongan' => 'Penata (III/c)',
                'nomor_sk_pengangkatan' => '800/001/2020',
                'nomor_sk_pemberhentian' => '800/002/2026',
                'jabatan_id' => $jabatan->id,
                'urutan' => 1,
                'status_aktif' => 1,
            ])
            ->assertRedirect(route('aparatur.show', $aparatur));

        $this->assertDatabaseHas('aparatur', [
            'id' => $aparatur->id,
            'nama_lengkap' => 'Pejabat Sesudah',
            'tempat_lahir' => 'Sinjai',
            'tanggal_lahir' => '1980-01-01 00:00:00',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'S1',
            'pangkat_golongan' => 'Penata (III/c)',
            'nomor_sk_pengangkatan' => '800/001/2020',
            'nomor_sk_pemberhentian' => '800/002/2026',
        ]);

        $this->actingAs($user)
            ->get(route('aparatur.show', $aparatur))
            ->assertOk()
            ->assertSee('Sinjai')
            ->assertSee('01-01-1980')
            ->assertSee('Penata (III/c)')
            ->assertSee('800/002/2026');
    }

    public function test_aparatur_table_shows_photo_nip_status_actions_and_pagination(): void
    {
        $user = $this->userWithRole('ADMIN');
        $jabatan = Jabatan::create(['nama' => 'Lurah', 'urutan' => 1, 'status_aktif' => true]);

        foreach (range(1, 17) as $number) {
            Aparatur::create([
                'nama_lengkap' => sprintf('Pejabat %02d', $number),
                'nip' => $number === 1 ? '19900101 202001 1 001' : null,
                'jabatan_id' => $jabatan->id,
                'foto_path' => $number === 1 ? 'aparatur/test.jpg' : null,
                'urutan' => $number,
                'status_aktif' => true,
            ]);
        }

        $this->actingAs($user)
            ->get('/aparatur')
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="aparatur-page', false)
            ->assertSee('class="aparatur-card', false)
            ->assertSee('Foto')
            ->assertSee('Nama Lengkap')
            ->assertSee('NIP')
            ->assertSee('Jabatan')
            ->assertSee('Status')
            ->assertSee('19900101 202001 1 001')
            ->assertSee('Menampilkan 1 hingga 10 dari 17 data')
            ->assertSee('Lihat detail')
            ->assertDontSee(route('aparatur.edit', Aparatur::query()->firstOrFail()), false)
            ->assertSee('src="/storage/aparatur/', false)
            ->assertDontSee('Pejabat 11');

        $this->actingAs($user)
            ->get('/aparatur?page=2')
            ->assertOk()
            ->assertSee('Menampilkan 11 hingga 17 dari 17 data')
            ->assertSee('Pejabat 11');
    }

    public function test_aparatur_list_is_ordered_by_position_hierarchy_then_person_order(): void
    {
        $user = $this->userWithRole('ADMIN');
        $lurah = Jabatan::create(['nama' => 'Lurah', 'urutan' => 1, 'status_aktif' => true]);
        $sekretaris = Jabatan::create(['nama' => 'Sekretaris Lurah', 'parent_id' => $lurah->id, 'urutan' => 1, 'status_aktif' => true]);
        $kasi = Jabatan::create(['nama' => 'Kasi Pelayanan Umum', 'parent_id' => $sekretaris->id, 'urutan' => 1, 'status_aktif' => true]);
        $staf = Jabatan::create(['nama' => 'Staf Seksi Pelayanan Umum', 'parent_id' => $kasi->id, 'urutan' => 1, 'status_aktif' => true]);
        $kepalaLingkungan = Jabatan::create(['nama' => 'Kepala Lingkungan', 'parent_id' => $lurah->id, 'urutan' => 2, 'status_aktif' => true]);

        foreach ([
            ['ZULFIAN', $staf, 2],
            ['LURAH', $lurah, 1],
            ['KEPALA LINGKUNGAN', $kepalaLingkungan, 1],
            ['RUKMINI', $kasi, 1],
            ['USMAN', $sekretaris, 1],
            ['WARNIDAH', $staf, 1],
        ] as [$name, $jabatan, $order]) {
            Aparatur::create([
                'nama_lengkap' => $name,
                'jabatan_id' => $jabatan->id,
                'urutan' => $order,
                'status_aktif' => true,
            ]);
        }

        $response = $this->actingAs($user)->get('/aparatur')->assertOk();
        $html = $response->getContent();
        $positions = array_map(fn (string $name): int|false => strpos($html, $name), [
            'LURAH',
            'USMAN',
            'RUKMINI',
            'WARNIDAH',
            'ZULFIAN',
            'KEPALA LINGKUNGAN',
        ]);

        $this->assertSame($positions, collect($positions)->sort()->values()->all());
    }

    public function test_jabatan_seeder_builds_the_reference_organization_hierarchy(): void
    {
        $this->seed(JabatanSeeder::class);

        $lurah = Jabatan::query()->where('nama', 'Lurah')->firstOrFail();
        $sekretaris = Jabatan::query()->where('nama', 'Sekretaris Lurah')->firstOrFail();

        $this->assertSame($lurah->id, $sekretaris->parent_id);
        $this->assertSame(
            $sekretaris->id,
            Jabatan::query()->where('nama', 'Kasi Pemerintahan')->value('parent_id'),
        );
        $this->assertSame(
            $lurah->id,
            Jabatan::query()->where('nama', 'Kepala Lingkungan Paruntu')->value('parent_id'),
        );
        $this->assertSame(4, Jabatan::query()->where('nama', 'like', 'Kepala Lingkungan %')->count());
        $this->assertDatabaseHas('jabatans', ['nama' => 'Sekretaris Lurah']);
        $this->assertDatabaseHas('jabatans', ['nama' => 'Kasi Pelayanan Umum']);
        $this->assertDatabaseHas('jabatans', ['nama' => 'Kasi PMD']);

        $this->seed(JabatanSeeder::class);
        $this->assertSame(12, Jabatan::query()->count());
    }

    public function test_aparatur_seeder_copies_official_photos_and_matches_sip_names_and_positions(): void
    {
        $this->seed(JabatanSeeder::class);
        $this->seed(AparaturSeeder::class);

        $this->assertSame(17, Aparatur::query()->count());
        $this->assertDatabaseHas('aparatur', [
            'nama_lengkap' => 'HARYADI AZIS, S.STP.,M.Si',
            'nip' => '19971110 202008 1 002',
            'foto_path' => 'aparatur/MxCskBm0E4APkuZxi7RA5vYaCEVPzLVs1AQkPpRX.jpg',
        ]);
        $this->assertSame(
            'Lurah',
            Aparatur::query()->where('nama_lengkap', 'HARYADI AZIS, S.STP.,M.Si')->firstOrFail()->jabatan->nama,
        );
        $this->assertFileExists(storage_path('app/public/aparatur/MxCskBm0E4APkuZxi7RA5vYaCEVPzLVs1AQkPpRX.jpg'));

        $this->seed(AparaturSeeder::class);
        $this->assertSame(17, Aparatur::query()->count());

        $this->get('/')
            ->assertOk()
            ->assertSee('HARYADI AZIS, S.STP.,M.Si')
            ->assertSee('USMAN L, S.Sos')
            ->assertSee('Kasi Pelayanan Umum')
            ->assertSee('BAHARUDDIN A.')
            ->assertSee('/storage/aparatur/MxCskBm0E4APkuZxi7RA5vYaCEVPzLVs1AQkPpRX.jpg');
    }

    public function test_jabatan_cannot_be_deleted_while_in_use(): void
    {
        $user = $this->userWithRole('ADMIN');
        $jabatan = Jabatan::create(['nama' => 'Lurah', 'urutan' => 1, 'status_aktif' => true]);
        Aparatur::create([
            'nama_lengkap' => 'Nama Pejabat Uji',
            'jabatan_id' => $jabatan->id,
            'urutan' => 1,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->delete('/jabatan/'.$jabatan->id)
            ->assertSessionHasErrors('jabatan');

        $this->assertDatabaseHas('jabatans', ['id' => $jabatan->id]);
    }

    public function test_public_profile_shows_only_active_positions_and_aparatur(): void
    {
        $root = Jabatan::create(['nama' => 'Lurah', 'urutan' => 1, 'status_aktif' => true]);
        $child = Jabatan::create(['nama' => 'Sekretaris', 'parent_id' => $root->id, 'urutan' => 1, 'status_aktif' => true]);
        $environmentPosition = Jabatan::create(['nama' => 'Kepala Lingkungan Paruntu', 'parent_id' => $root->id, 'urutan' => 2, 'status_aktif' => true]);
        $bentengPosition = Jabatan::create(['nama' => 'Kepala Lingkungan Benteng', 'parent_id' => $root->id, 'urutan' => 3, 'status_aktif' => true]);
        $rwPosition = Jabatan::create(['nama' => 'Ketua RW 001', 'parent_id' => $bentengPosition->id, 'urutan' => 4, 'status_aktif' => true]);
        $rtPositions = collect(['001', '002', '003'])->map(fn (string $number, int $index) => Jabatan::create([
            'nama' => 'Ketua RT '.$number.' / RW 001',
            'parent_id' => $bentengPosition->id,
            'urutan' => $index + 1,
            'status_aktif' => true,
        ]));
        $sectionPosition = Jabatan::create(['nama' => 'Kasi Pemerintahan', 'parent_id' => $child->id, 'urutan' => 1, 'status_aktif' => true]);
        $staffPosition = Jabatan::create(['nama' => 'Staf Seksi Pemerintahan', 'parent_id' => $sectionPosition->id, 'urutan' => 1, 'status_aktif' => true]);
        $operatorPosition = Jabatan::create(['nama' => 'Operator Layanan Operasional Seksi Pemerintahan', 'parent_id' => $sectionPosition->id, 'urutan' => 2, 'status_aktif' => true]);
        $penataPosition = Jabatan::create(['nama' => 'Penata Layanan Operasional Seksi Pemerintahan', 'parent_id' => $sectionPosition->id, 'urutan' => 3, 'status_aktif' => true]);
        $inactiveJabatan = Jabatan::create(['nama' => 'Jabatan Rahasia Uji', 'urutan' => 2, 'status_aktif' => false]);

        Aparatur::create([
            'nama_lengkap' => 'Pejabat Aktif Uji',
            'jabatan_id' => $child->id,
            'urutan' => 1,
            'status_aktif' => true,
        ]);
        Aparatur::create([
            'nama_lengkap' => 'Kepala Lingkungan Aktif Uji',
            'nip' => '19800101 202001 1 001',
            'jabatan_id' => $environmentPosition->id,
            'urutan' => 1,
            'status_aktif' => true,
        ]);
        Aparatur::create([
            'nama_lengkap' => 'Ketua RW Aktif Uji',
            'jabatan_id' => $rwPosition->id,
            'urutan' => 1,
            'status_aktif' => true,
        ]);
        foreach ($rtPositions as $index => $rtPosition) {
            Aparatur::create([
                'nama_lengkap' => 'Ketua RT Aktif Uji '.($index + 1),
                'jabatan_id' => $rtPosition->id,
                'urutan' => 1,
                'status_aktif' => true,
            ]);
        }
        Aparatur::create([
            'nama_lengkap' => 'Kasi Aktif Uji',
            'jabatan_id' => $sectionPosition->id,
            'urutan' => 1,
            'status_aktif' => true,
        ]);
        Aparatur::create([
            'nama_lengkap' => 'Staf Pemerintahan Aktif Uji',
            'jabatan_id' => $staffPosition->id,
            'urutan' => 1,
            'status_aktif' => true,
        ]);
        Aparatur::create([
            'nama_lengkap' => 'Operator Aktif Uji',
            'jabatan_id' => $operatorPosition->id,
            'urutan' => 1,
            'status_aktif' => true,
        ]);
        Aparatur::create([
            'nama_lengkap' => 'Penata Aktif Uji',
            'jabatan_id' => $penataPosition->id,
            'urutan' => 1,
            'status_aktif' => true,
        ]);
        Aparatur::create([
            'nama_lengkap' => 'Pejabat Nonaktif Uji',
            'jabatan_id' => $inactiveJabatan->id,
            'urutan' => 1,
            'status_aktif' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Struktur Organisasi')
            ->assertSee('Lurah')
            ->assertSee('Sekretaris')
            ->assertSee('Pimpinan Kelurahan')
            ->assertSee('grid grid-cols-1 gap-3 border-t border-slate-100 px-5 py-5', false)
            ->assertSee('Kepala Lingkungan')
            ->assertSee('Kepala Seksi & Staf')
            ->assertSee('Kepala Lingkungan Paruntu')
            ->assertSee('Kasi Pemerintahan')
            ->assertSee('Pejabat Aktif Uji')
            ->assertSee('Kepala Lingkungan Aktif Uji')
            ->assertSeeInOrder([
                'Kepala Lingkungan Benteng',
                'Ketua RW 001',
                'Ketua RW Aktif Uji',
                'Ketua RT 001',
                'Ketua RT Aktif Uji 1',
                'Ketua RT 002',
                'Ketua RT Aktif Uji 2',
                'Ketua RT 003',
                'Ketua RT Aktif Uji 3',
            ])
            ->assertSee('NIP: 19800101 202001 1 001')
            ->assertSee('Kasi Aktif Uji')
            ->assertSeeInOrder([
                'Kasi Pemerintahan',
                'Kasi Aktif Uji',
                'Penata Layanan Operasional Seksi Pemerintahan',
                'Penata Aktif Uji',
                'Operator Layanan Operasional Seksi Pemerintahan',
                'Operator Aktif Uji',
                'Staf Seksi Pemerintahan',
            ])
            ->assertDontSee('Jabatan Rahasia Uji')
            ->assertDontSee('Pejabat Nonaktif Uji');

        $response = $this->get('/');
        $this->assertSame(1, substr_count($response->getContent(), 'Ketua RW 001'));
        $this->assertSame(1, substr_count($response->getContent(), 'Ketua RT 001'));
        $this->assertSame(1, substr_count($response->getContent(), 'Ketua RT 002'));
        $this->assertSame(1, substr_count($response->getContent(), 'Ketua RT 003'));
    }

    public function test_pimpinan_can_view_but_cannot_manage_aparatur(): void
    {
        $user = $this->userWithRole('PIMPINAN');

        $this->actingAs($user)
            ->get('/aparatur')
            ->assertOk();

        $this->actingAs($user)
            ->post('/aparatur', [
                'nama_lengkap' => 'Tidak Diizinkan',
                'jabatan_id' => 1,
                'urutan' => 1,
                'status_aktif' => 1,
            ])
            ->assertForbidden();
    }

    private function userWithRole(string $name): User
    {
        $role = Role::create(['name' => $name]);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
