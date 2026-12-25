<?php

namespace Tests\Feature;

use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortalContentSeeder::class);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('publicPages')]
    public function test_halaman_publik_dapat_diakses(string $routeName, string $expectedText, array $params = []): void
    {
        $response = $this->get(route($routeName, $params));

        $response->assertOk()
            ->assertSee('Akper Banua Sehat')
            ->assertSee($expectedText)
            ->assertDontSee('cdn.tailwindcss.com', false)
            ->assertDontSee('cdn.jsdelivr.net', false);
    }

    public static function publicPages(): array
    {
        return [
            'beranda' => ['home', 'Mencetak Tenaga Keperawatan Profesional dan Humanis'],
            'profil' => ['profil', 'Visi'],
            'program studi' => ['program-studi', 'Diploma III (D3) Keperawatan'],
            'fasilitas' => ['fasilitas', 'Laboratorium Keperawatan Terpadu'],
            'daftar berita' => ['berita.index', 'Berita & Informasi Kampus'],
            'detail berita' => ['berita.show', 'Wisuda Angkatan XII', ['slug' => 'wisuda-angkatan-xii-148-perawat-muda-resmi-dilantik']],
            'daftar pelatihan' => ['pelatihan.index', 'Jadwal Pelatihan & Sertifikasi'],
            'detail pelatihan' => ['pelatihan.show', 'Basic Trauma Cardiac Life Support (BTCLS)', ['slug' => 'plt-2027-01']],
        ];
    }

    public function test_beranda_menampilkan_tiga_pelatihan_terdekat_saja(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('PLT-2027-01')
            ->assertSee('PLT-2027-02')
            ->assertSee('PLT-2027-03')
            ->assertDontSee('PLT-2027-07')
            ->assertDontSee('Keperawatan Komunitas & Puskesmas')
            ->assertDontSee('PLT-2026-05')
            ->assertDontSee('PLT-2026-06');

        $this->assertSame(3, substr_count($response->getContent(), 'Lihat Detail'));
        $response->assertSee('heroSlider', false);
    }

    public function test_daftar_pelatihan_hanya_menampilkan_data_published(): void
    {
        $response = $this->get(route('pelatihan.index'));

        $response->assertOk()
            ->assertSee('PLT-2027-01')
            ->assertSee('PLT-2026-05')
            ->assertSee('PLT-2026-06')
            ->assertDontSee('PLT-2027-07')
            ->assertDontSee('Keperawatan Komunitas & Puskesmas')
            ->assertSee('Menampilkan 6 program pelatihan');
    }

    public function test_filter_jenis_pelatihan(): void
    {
        $this->get(route('pelatihan.index', ['jenis' => 'sertifikasi']))
            ->assertOk()
            ->assertSee('Menampilkan 3 program pelatihan')
            ->assertSee('PLT-2027-01')
            ->assertSee('PLT-2027-03')
            ->assertSee('PLT-2026-06')
            ->assertDontSee('PLT-2027-02')
            ->assertDontSee('PLT-2027-04');
    }

    public function test_filter_status_pelatihan(): void
    {
        $this->get(route('pelatihan.index', ['status' => 'akan-datang']))
            ->assertOk()
            ->assertSee('Menampilkan 4 program pelatihan')
            ->assertSee('PLT-2027-01')
            ->assertDontSee('PLT-2026-05')
            ->assertDontSee('PLT-2026-06');

        $this->get(route('pelatihan.index', ['status' => 'berlangsung']))
            ->assertOk()
            ->assertSee('Menampilkan 1 program pelatihan')
            ->assertSee('PLT-2026-05')
            ->assertDontSee('PLT-2027-01');

        $this->get(route('pelatihan.index', ['status' => 'selesai']))
            ->assertOk()
            ->assertSee('Menampilkan 1 program pelatihan')
            ->assertSee('PLT-2026-06')
            ->assertDontSee('PLT-2026-05');
    }

    public function test_pencarian_dan_filter_gabungan_pelatihan(): void
    {
        $this->get(route('pelatihan.index', ['q' => 'BTCLS']))
            ->assertOk()
            ->assertSee('Menampilkan 1 program pelatihan')
            ->assertSee('PLT-2027-01')
            ->assertDontSee('PLT-2027-02');

        $this->get(route('pelatihan.index', ['q' => 'wound care', 'jenis' => 'sertifikasi']))
            ->assertOk()
            ->assertSee('Belum ada pelatihan yang sesuai');
    }

    public function test_detail_pelatihan_draf_dan_slug_tidak_ditemukan_menghasilkan_404(): void
    {
        $this->get(route('pelatihan.show', 'plt-2027-07'))->assertNotFound();
        $this->get(route('pelatihan.show', 'tidak-ada'))->assertNotFound();
    }

    public function test_pencarian_dan_kategori_berita(): void
    {
        $this->get(route('berita.index', ['q' => 'wisuda']))
            ->assertOk()
            ->assertSee('Menampilkan 1 berita')
            ->assertSee('Wisuda Angkatan XII')
            ->assertDontSee('Penandatanganan MoU');

        $this->get(route('berita.index', ['kategori' => 'Kerja Sama']))
            ->assertOk()
            ->assertSee('Menampilkan 1 berita')
            ->assertSee('Penandatanganan MoU Praktik Klinik')
            ->assertDontSee('Wisuda Angkatan XII');
    }

    public function test_detail_berita_slug_tidak_ditemukan_menghasilkan_404(): void
    {
        $this->get(route('berita.show', 'berita-tidak-ada'))->assertNotFound();
    }

    public function test_tidak_ada_tombol_pendaftaran_online_dan_semua_gambar_lokal(): void
    {
        foreach (['home', 'pelatihan.index', 'pelatihan.show' => ['slug' => 'plt-2027-01']] as $key => $value) {
            $route = is_int($key) ? $value : $key;
            $params = is_array($value) ? $value : [];

            $this->get(route($route, $params))
                ->assertOk()
                ->assertDontSee('Daftar Online')
                ->assertDontSee('Detail &amp; Daftar');
        }

        foreach (glob(public_path('images/*.jpg')) as $image) {
            $this->assertFileExists($image);
        }

        $this->get(route('home'))
            ->assertSee(asset('images/hero_kampus.jpg'))
            ->assertSee(asset('images/hero_praktik.jpg'))
            ->assertDontSee('https://', false);
    }
}
