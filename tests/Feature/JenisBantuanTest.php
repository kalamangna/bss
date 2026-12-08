<?php

namespace Tests\Feature;

use App\Models\JenisBantuan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JenisBantuanTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::create(['name' => 'ADMIN']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_admin_can_view_and_filter_jenis_bantuan(): void
    {
        $user = $this->admin();
        JenisBantuan::create(['nama_bantuan' => 'PKH', 'sumber_bantuan' => 'Kementerian Sosial', 'status_aktif' => true]);
        JenisBantuan::create(['nama_bantuan' => 'BLT Desa', 'sumber_bantuan' => 'Pemerintah Kelurahan', 'status_aktif' => false]);

        $this->actingAs($user)
            ->get('/jenis-bantuan?search=PKH&status=aktif')
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="assistance-page', false)
            ->assertSee('PKH')
            ->assertSee('Bantuan Pangan Beras')
            ->assertDontSee('BLT Desa')
            ->assertSee('Cari bantuan')
            ->assertSee('Semua status');
    }

    public function test_bantuan_pangan_beras_is_available_in_recipient_forms(): void
    {
        $user = $this->admin();
        $family = \App\Models\Keluarga::create([
            'no_kk' => '7307010101010021',
            'nama_kepala_keluarga' => 'Keluarga Uji',
            'wilayah_id' => \App\Models\Wilayah::create([
                'kode_wilayah' => 'BKG-BERAS',
                'lingkungan' => 'Bongki',
                'rw' => '001',
                'rt' => '001',
                'status_aktif' => true,
            ])->id,
            'status_aktif' => true,
        ]);
        $assistance = JenisBantuan::firstOrCreate([
            'nama_bantuan' => 'Bantuan Pangan Beras',
        ], [
            'sumber_bantuan' => 'Pemerintah',
            'status_aktif' => true,
        ]);
        $recipient = \App\Models\PenerimaBantuan::create([
            'keluarga_id' => $family->id,
            'jenis_bantuan_id' => $assistance->id,
            'status' => 'AKTIF',
        ]);

        $this->actingAs($user)
            ->get('/penerima-bantuan')
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="assistance-page', false)
            ->assertSee('Bantuan Pangan Beras');

        $this->actingAs($user)
            ->get('/penerima-bantuan/'.$recipient->id.'/edit')
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="assistance-page', false)
            ->assertSee('Bantuan Pangan Beras');
    }

    public function test_duplicate_jenis_bantuan_name_is_rejected(): void
    {
        $user = $this->admin();
        JenisBantuan::create(['nama_bantuan' => 'PKH', 'status_aktif' => true]);

        $this->actingAs($user)
            ->post('/jenis-bantuan', [
                'nama_bantuan' => 'PKH',
                'sumber_bantuan' => 'Kementerian Sosial',
            ])
            ->assertSessionHasErrors('nama_bantuan');

        $this->assertDatabaseCount('jenis_bantuan', 2);
        $this->assertDatabaseHas('jenis_bantuan', ['nama_bantuan' => 'Bantuan Pangan Beras']);
    }

    public function test_lainnya_value_is_saved_as_custom_name_and_source(): void
    {
        $user = $this->admin();

        $this->actingAs($user)
            ->post('/jenis-bantuan', [
                'nama_bantuan' => '__lainnya__',
                'nama_bantuan_lainnya' => 'Bantuan Komunitas Bongki',
                'sumber_bantuan' => '__lainnya__',
                'sumber_bantuan_lainnya' => 'Komunitas Lokal',
                'keterangan' => 'Dukungan warga.',
            ])
            ->assertRedirect('/jenis-bantuan');

        $this->assertDatabaseHas('jenis_bantuan', [
            'nama_bantuan' => 'Bantuan Komunitas Bongki',
            'sumber_bantuan' => 'Komunitas Lokal',
        ]);
    }

    public function test_admin_can_edit_jenis_bantuan(): void
    {
        $user = $this->admin();
        $jenisBantuan = JenisBantuan::create(['nama_bantuan' => 'PKH', 'status_aktif' => true]);

        $this->actingAs($user)
            ->get('/jenis-bantuan/'.$jenisBantuan->id.'/edit')
            ->assertOk()
            ->assertSee('id="bss-topbar"', false)
            ->assertSee('class="assistance-page', false)
            ->assertSee('Edit Jenis Bantuan');

        $this->actingAs($user)
            ->put('/jenis-bantuan/'.$jenisBantuan->id, [
                'nama_bantuan' => 'PKH Perubahan',
                'sumber_bantuan' => 'Kementerian Sosial',
                'status_aktif' => true,
            ])
            ->assertRedirect('/jenis-bantuan');

        $this->assertDatabaseHas('jenis_bantuan', ['id' => $jenisBantuan->id, 'nama_bantuan' => 'PKH Perubahan']);
    }

    public function test_toggle_status_changes_status_without_deleting_record(): void
    {
        $user = $this->admin();
        $jenisBantuan = JenisBantuan::create(['nama_bantuan' => 'BLT Desa', 'status_aktif' => true]);

        $this->actingAs($user)
            ->patch('/jenis-bantuan/'.$jenisBantuan->id.'/toggle-status')
            ->assertRedirect('/jenis-bantuan');

        $this->assertDatabaseHas('jenis_bantuan', ['id' => $jenisBantuan->id, 'status_aktif' => false]);
    }
}
