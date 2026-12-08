<?php

namespace Tests\Feature;

use App\Models\JenisBantuan;
use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Models\PenerimaBantuan;
use App\Models\Role;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenerimaBantuanSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_search_recipients_by_family_or_resident_identity(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $assistance = JenisBantuan::create([
            'nama_bantuan' => 'PKH',
            'sumber_bantuan' => 'Pemerintah',
            'status_aktif' => true,
        ]);

        $firstFamily = $this->family('7307010101010001', 'Nur Rahmat');
        Penduduk::create([
            'keluarga_id' => $firstFamily->id,
            'nik' => '7371100312900006',
            'nama_lengkap' => 'Nur Rahmat',
            'hubungan_keluarga' => 'Kepala Keluarga',
            'status_aktif' => true,
        ]);
        $firstRecipient = PenerimaBantuan::create([
            'keluarga_id' => $firstFamily->id,
            'jenis_bantuan_id' => $assistance->id,
            'status' => 'AKTIF',
        ]);

        $secondFamily = $this->family('7307010101010002', 'Siti Aminah');
        $secondRecipient = PenerimaBantuan::create([
            'keluarga_id' => $secondFamily->id,
            'jenis_bantuan_id' => $assistance->id,
            'status' => 'AKTIF',
        ]);

        foreach (['7307010101010001', 'Nur Rahmat'] as $search) {
            $this->actingAs($user)
                ->get('/penerima-bantuan?search='.urlencode($search))
                ->assertOk()
                ->assertSee('id="bss-topbar"', false)
                ->assertSee('class="assistance-page', false)
                ->assertViewHas('penerima', function ($penerima) use ($firstRecipient, $secondRecipient): bool {
                    return $penerima->pluck('id')->all() === [$firstRecipient->id]
                        && ! $penerima->pluck('id')->contains($secondRecipient->id);
                });
        }
    }

    public function test_family_can_receive_multiple_active_assistance_types(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $family = $this->family('7307010101010010', 'Keluarga Bantuan');
        $pkh = JenisBantuan::create([
            'nama_bantuan' => 'PKH',
            'sumber_bantuan' => 'Pemerintah',
            'status_aktif' => true,
        ]);
        $bpnt = JenisBantuan::create([
            'nama_bantuan' => 'BPNT',
            'sumber_bantuan' => 'Pemerintah',
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->post('/penerima-bantuan', [
                'keluarga_id' => $family->id,
                'bantuan_ids' => [$pkh->id, $bpnt->id],
                'status' => 'AKTIF',
            ])
            ->assertRedirect('/penerima-bantuan');

        $this->assertDatabaseHas('penerima_bantuan', [
            'keluarga_id' => $family->id,
            'jenis_bantuan_id' => $pkh->id,
            'status' => 'AKTIF',
        ]);
        $this->assertDatabaseHas('penerima_bantuan', [
            'keluarga_id' => $family->id,
            'jenis_bantuan_id' => $bpnt->id,
            'status' => 'AKTIF',
        ]);
        $this->assertSame(2, PenerimaBantuan::where('keluarga_id', $family->id)->count());
    }

    public function test_edit_can_add_another_active_assistance_type_for_same_family(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $family = $this->family('7307010101010020', 'Keluarga Edit Bantuan');
        $pkh = JenisBantuan::create([
            'nama_bantuan' => 'PKH Edit',
            'sumber_bantuan' => 'Pemerintah',
            'status_aktif' => true,
        ]);
        $bpnt = JenisBantuan::create([
            'nama_bantuan' => 'BPNT Edit',
            'sumber_bantuan' => 'Pemerintah',
            'status_aktif' => true,
        ]);
        $recipient = PenerimaBantuan::create([
            'keluarga_id' => $family->id,
            'jenis_bantuan_id' => $pkh->id,
            'status' => 'AKTIF',
        ]);

        $this->actingAs($user)
            ->put('/penerima-bantuan/'.$recipient->id, [
                'keluarga_id' => $family->id,
                'bantuan_ids' => [$pkh->id, $bpnt->id],
                'status' => 'AKTIF',
            ])
            ->assertRedirect('/penerima-bantuan');

        $this->assertSame(2, PenerimaBantuan::where('keluarga_id', $family->id)->where('status', 'AKTIF')->count());
        $this->assertDatabaseHas('penerima_bantuan', [
            'keluarga_id' => $family->id,
            'jenis_bantuan_id' => $bpnt->id,
            'status' => 'AKTIF',
        ]);
    }

    public function test_recipient_list_groups_multiple_assistance_types_under_one_family(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $family = $this->family('7307010101010030', 'Keluarga Gabungan');
        $pkh = JenisBantuan::create(['nama_bantuan' => 'PKH Gabungan', 'status_aktif' => true]);
        $beras = JenisBantuan::create(['nama_bantuan' => 'Bantuan Pangan Beras Gabungan', 'status_aktif' => true]);

        PenerimaBantuan::create(['keluarga_id' => $family->id, 'jenis_bantuan_id' => $pkh->id, 'status' => 'AKTIF']);
        PenerimaBantuan::create(['keluarga_id' => $family->id, 'jenis_bantuan_id' => $beras->id, 'status' => 'AKTIF']);

        $response = $this->actingAs($user)->get('/penerima-bantuan');

        $response->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="assistance-page', false)
            ->assertViewHas('penerima', fn ($recipients) => $recipients->count() === 1
                && str_contains($recipients->first()->jenisBantuan->nama_bantuan, 'PKH Gabungan')
                && str_contains($recipients->first()->jenisBantuan->nama_bantuan, 'Bantuan Pangan Beras Gabungan'));
    }

    public function test_family_detail_displays_duplicate_assistance_type_once(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $family = $this->family('7307010101010040', 'Keluarga Detail Bantuan');
        $assistance = JenisBantuan::create([
            'nama_bantuan' => 'Bantuan Pangan Beras Detail',
            'status_aktif' => true,
        ]);

        PenerimaBantuan::create([
            'keluarga_id' => $family->id,
            'jenis_bantuan_id' => $assistance->id,
            'status' => 'AKTIF',
        ]);
        PenerimaBantuan::create([
            'keluarga_id' => $family->id,
            'jenis_bantuan_id' => $assistance->id,
            'status' => 'AKTIF',
        ]);

        $response = $this->actingAs($user)->get('/keluarga/'.$family->id);

        $response->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), 'Bantuan Pangan Beras Detail'));
    }

    private function family(string $noKk, string $name): Keluarga
    {
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'BKG-'.$noKk,
            'lingkungan' => 'Bongki',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);

        return Keluarga::create([
            'no_kk' => $noKk,
            'nama_kepala_keluarga' => $name,
            'alamat_lengkap' => 'Jl. Persatuan No. 10',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
    }
}
