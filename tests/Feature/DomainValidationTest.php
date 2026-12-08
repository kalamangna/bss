<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DomainValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_family_creation_requires_a_sixteen_digit_family_number(): void
    {
        $role = Role::create(['name' => 'ADMIN']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->post('/keluarga', [
                'no_kk' => '12345',
                'nama_kepala_keluarga' => 'Warga Uji',
                'wilayah_id' => 1,
            ])
            ->assertSessionHasErrors('no_kk');
    }
}
