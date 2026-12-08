<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContactPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_contact_details_map_and_navigation_link(): void
    {
        $response = $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Temukan Kami')
            ->assertSee('Jl. Bulu Patukku No. 5, Kelurahan Bongki, Kecamatan Sinjai Utara, Kabupaten Sinjai')
            ->assertSee('WhatsApp')
            ->assertSee('082 215 585 535')
            ->assertSee('kelurahanbongki.90@gmail.com')
            ->assertSee('Senin – Jumat, 08.00 – 16.00 WITA')
            ->assertSee('Kelurahan Bongki')
            ->assertSee('@kelurahanbongki')
            ->assertSee('href="https://www.instagram.com/kelurahanbongki/"', false)
            ->assertSee('href="https://www.facebook.com/kelurahanbongki/"', false)
            ->assertSee('href="https://wa.me/6282215585535"', false)
            ->assertSee('href="mailto:kelurahanbongki.90@gmail.com"', false)
            ->assertSee('title="Peta lokasi Kantor Lurah Bongki"', false)
            ->assertSeeInOrder(['id="peta-penduduk"', 'id="pengumuman"', 'id="kontak"'], false);

        $this->assertSame(2, substr_count($response->getContent(), route('public.home').'#kontak'));
    }
}