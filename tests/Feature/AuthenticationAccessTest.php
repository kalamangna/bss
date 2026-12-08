<?php

namespace Tests\Feature;

use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Models\Rumah;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_public_service_landing_page(): void
    {
        $this->get(route('public.layanan.landing'))
            ->assertOk()
            ->assertSee('SISTEM PELAYANAN')
            ->assertSee('Kelurahan')
            ->assertSee('Ajukan Permohonan')
            ->assertSee('href="#layanan"', false)
            ->assertSee('id="service-list-container" hidden', false)
            ->assertSee('data-show-service-list')
            ->assertSee('Layanan Administrasi')
            ->assertSee('Cek Status Permohonan')
            ->assertSee(route('public.skm'), false)
            ->assertSee('Survei Kepuasan Masyarakat')
            ->assertSee('status-modal');
    }

    public function test_guest_can_view_public_skm_poster_page(): void
    {
        $this->get(route('public.skm'))
            ->assertOk()
            ->assertSee('Survei Kepuasan Masyarakat')
            ->assertSee('images/referensi-template-halaman-skm.jpeg')
            ->assertSee('href="https://docs.google.com/forms/d/e/1FAIpQLSeTDdwAiuontuXapE8o0NArjWIaxJ4KRCD3P_X7fdpazAcgfQ/viewform?usp=sharing&amp;ouid=104530096821820824286"', false)
            ->assertDontSee('q.me-qr.com')
            ->assertSee('Klik di sini untuk mengisi Survei Kepuasan Masyarakat');
    }

    public function test_guest_can_view_public_homepage(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('BSS Bongki')
            ->assertSee('public-preloader')
            ->assertSee('Memuat BSS Bongki...')
            ->assertSee('Data tertata, pelayanan warga lebih terarah.')
            ->assertSee('Masuk ke BSS')
            ->assertDontSee('Layanan Administrasi')
            ->assertSee('#profil')
            ->assertSee('Sejarah Kelurahan')
            ->assertSee('Visi')
            ->assertDontSee('Statistik BSS')
            ->assertSee('Statistik Kelurahan')
            ->assertSee('Jenis pekerjaan')
            ->assertSee('Peta Penduduk')
            ->assertDontSee('Pengelolaan informasi')
            ->assertDontSee('Informasi layanan dan data BSS')
            ->assertSee('Klasifikasi usia')
            ->assertSee('Jenis kelamin')
            ->assertSee('Wajib pilih (&gt;=17 tahun)', false)
            ->assertSeeInOrder([
                'Data tertata, pelayanan warga lebih terarah.',
                'Profil Kelurahan Bongki',
                'Sejarah Kelurahan',
                'Visi',
                'Statistik Kelurahan',
            ])
            ->assertDontSee('Tentang BSS')
            ->assertDontSee('Fondasi data untuk Bongki.')
            ->assertSee(route('login'), false)
            ->assertSee('public-theme-toggle')
            ->assertSee('public-menu-toggle');
        $this->get('/')
            ->assertDontSee('Ruang Lingkup');
    }

    public function test_guest_can_view_public_kelurahan_profile(): void
    {
        $this->get('/profil')->assertRedirect('/#profil');
    }

    public function test_public_statistics_show_empty_state_when_there_are_no_active_records(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Statistik Kelurahan')
            ->assertSee('Belum ada data untuk ditampilkan.')
            ->assertSee('Belum ada data wilayah aktif.')
            ->assertSee('0 aktif');
    }

    public function test_public_statistics_aggregate_active_residents_and_regions_without_showing_identity(): void
    {
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'PUB-STAT-01',
            'lingkungan' => 'Paruntu',
            'rw' => '001',
            'rt' => '002',
            'status_aktif' => true,
        ]);
        Wilayah::create([
            'kode_wilayah' => 'PUB-STAT-02',
            'lingkungan' => 'Benteng',
            'rw' => '001',
            'rt' => '001',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7300000000000011',
            'nama_kepala_keluarga' => 'Nama Kepala Rahasia',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
        Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7300000000000021',
            'nama_lengkap' => 'Nama Penduduk Rahasia',
            'hubungan_keluarga' => 'Kepala Keluarga',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => now()->subYears(30)->toDateString(),
            'agama' => 'Islam',
            'status_perkawinan' => 'Kawin',
            'pendidikan_terakhir' => 'SLTA/Sederajat',
            'pekerjaan_utama' => 'Petani',
            'status_aktif' => true,
        ]);
        Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7300000000000022',
            'nama_lengkap' => 'Nama Anak Rahasia',
            'hubungan_keluarga' => 'Anak',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => now()->subYears(12)->toDateString(),
            'agama' => 'Islam',
            'status_perkawinan' => 'Belum Kawin',
            'pendidikan_terakhir' => 'SLTP/Sederajat',
            'pekerjaan_utama' => 'Pelajar',
            'status_aktif' => true,
        ]);
        Penduduk::create([
            'keluarga_id' => $keluarga->id,
            'nik' => '7300000000000023',
            'nama_lengkap' => 'Nama Tanpa Tanggal Lahir',
            'hubungan_keluarga' => 'Anak',
            'status_aktif' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('3 aktif')
            ->assertSee('Petani')
            ->assertSee('Pelajar')
            ->assertSee('Islam')
            ->assertSee('Laki-laki')
            ->assertSee('Perempuan')
            ->assertSee('Tanggal lahir tidak diketahui')
            ->assertSee('data-public-donut')
            ->assertSee('data-public-donut-chart')
            ->assertSee('data-public-donut-item')
            ->assertSee('data-color=')
            ->assertSee('data-start=')
            ->assertSee('data-public-bar-item')
            ->assertSee('data-public-territory-chart')
            ->assertSee('data-territory-row')
            ->assertSee('data-territory-kind="rt"', false)
            ->assertSee('data-territory-kind="rw"', false)
            ->assertSee('Kawin')
            ->assertSee('SLTA/Sederajat')
            ->assertSee('Paruntu')
            ->assertSee('aria-label="Paruntu: 3"', false)
            ->assertSee('Benteng')
            ->assertSee('aria-label="Benteng: 0"', false)
            ->assertSee('RT')
            ->assertSee('RW')
            ->assertSee('Nama Penduduk Rahasia')
            ->assertDontSee('7300000000000021');
    }

    public function test_guest_can_view_public_resident_map_below_statistics_with_masked_identifiers(): void
    {
        $wilayah = Wilayah::create([
            'kode_wilayah' => 'PUB-MAP-01',
            'lingkungan' => 'Benteng',
            'rw' => '001',
            'rt' => '002',
            'status_aktif' => true,
        ]);
        $keluarga = Keluarga::create([
            'no_kk' => '7300000000000011',
            'nik_kepala_keluarga' => '7300000000000021',
            'nama_kepala_keluarga' => 'Kepala Keluarga Peta',
            'wilayah_id' => $wilayah->id,
            'status_aktif' => true,
        ]);
        $rumah = Rumah::create([
            'latitude' => -5.1242000,
            'longitude' => 120.2536000,
        ]);
        $keluarga->rumah()->attach($rumah);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Peta Penduduk')
            ->assertSeeInOrder(['id="statistik"', 'id="peta-penduduk"'], false)
            ->assertSee('button:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind])', false)
            ->assertSee('Cari penduduk')
            ->assertSee('public-map-filter--teal', false)
            ->assertSee('Semua RT')
            ->assertSee('Semua RW')
            ->assertSee('{"001":["002"]}', false)
            ->assertSee('Nama penduduk')
            ->assertSee('Benteng')
            ->assertSee('Kepala Keluarga Peta')
            ->assertSee('id="public-map-drilldown"', false)
            ->assertSee(".replace(/^./u, (character) => character.toLocaleUpperCase('id-ID'))", false)
            ->assertSee('Lingkungan ${escapeHtml(formatEnvironment(properties.environment))}', false)
            ->assertSee('RW ${escapeHtml(properties.rw)} / RT ${escapeHtml(properties.rt)}', false)
            ->assertSee('value="satellite"', false)
            ->assertSee('maxNativeZoom: 19')
            ->assertSee('World_Imagery')
            ->assertDontSee('Peta Kelurahan Bongki')
            ->assertDontSee('public-reference-map-pdf')
            ->assertSee('7300********0021')
            ->assertSee('7300********0011')
            ->assertDontSee('7300000000000021')
            ->assertDontSee('7300000000000011')
            ->assertSee('bongki-rt-boundaries.geojson')
            ->assertDontSee('unpkg.com/leaflet')
            ->assertDontSee('rbi-2022-sinjai-admin.geojson')
            ->assertDontSee('73070700040001_WS.jpg')
            ->assertDontSee('penduduk.map-profile');
    }

    public function test_guest_can_view_kelurahan_reference_map_from_project_files(): void
    {
        $this->get(route('public.reference-village-map', 'lingkungan'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('x-content-type-options', 'nosniff');
    }

    public function test_guest_can_view_login_page(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Lambang Kabupaten Sinjai')
            ->assertSee('Kelurahan Bongki · Sinjai Utara')
            ->assertDontSee('Selamat datang kembali')
            ->assertDontSee('Masuk dengan akun terdaftar untuk melanjutkan ke BSS Bongki.')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false)
            ->assertSee('Akses khusus petugas berwenang')
            ->assertSee('login-card-frame')
            ->assertSee('login-card-enter')
            ->assertSee('login-corner-glide')
            ->assertSee('login-corner-accents')
            ->assertSee('login-card-clip')
            ->assertSee('clipPathUnits="objectBoundingBox"', false)
            ->assertSee('0 0 0 1000px #0c1b2b inset')
            ->assertSee('-webkit-text-fill-color: #eef6fc')
            ->assertSee('prefers-reduced-motion')
            ->assertDontSee('Buat akun')
            ->assertDontSee('Google')
            ->assertDontSee('Apple');
    }

    public function test_guest_is_redirected_from_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/wilayah')->assertRedirect('/login');
        $this->get('/keluarga')->assertRedirect('/login');
        $this->get('/import')->assertRedirect('/login');
    }
}
