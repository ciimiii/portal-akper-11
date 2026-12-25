<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\Training;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->admin = User::factory()->admin()->create([
            'password' => 'rahasia-admin-123',
        ]);
        $this->editor = User::factory()->editor()->create([
            'password' => 'rahasia-editor-123',
        ]);
    }

    public function test_crud_pelatihan_validasi_slug_gambar_dan_tampil_di_publik(): void
    {
        $image = UploadedFile::fake()->image('btcls.jpg', 800, 600)->size(500);

        $payload = [
            'title' => 'Pelatihan Kegawatdaruratan Dasar',
            'slug' => '',
            'type' => Training::TYPE_SERTIFIKASI,
            'description' => 'Deskripsi lengkap pelatihan kegawatdaruratan.',
            'organizer' => 'Akper Banua Sehat',
            'location' => 'Aula Utama',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(12)->toDateString(),
            'registration_deadline' => now()->addDays(5)->toDateString(),
            'quota' => 30,
            'fee' => 1500000,
            'certificate_name' => 'Sertifikat Kemenkes',
            'contact' => 'panitia@banuasehat.ac.id',
            'image' => $image,
            'is_published' => '1',
        ];

        // Editor boleh membuat pelatihan
        $this->actingAs($this->editor)
            ->post(route('admin.trainings.store'), $payload)
            ->assertRedirect(route('admin.trainings.index'));

        $training = Training::query()->where('slug', 'pelatihan-kegawatdaruratan-dasar')->firstOrFail();
        $this->assertNotNull($training->image_path);
        Storage::disk('public')->assertExists($training->image_path);

        // Slug otomatis mendapat sufiks unik bila judul sama & slug kosong
        $this->actingAs($this->editor)
            ->post(route('admin.trainings.store'), array_merge($payload, ['image' => null, 'is_published' => '0']))
            ->assertRedirect(route('admin.trainings.index'));

        $draft = Training::query()->where('slug', 'pelatihan-kegawatdaruratan-dasar-2')->firstOrFail();
        $this->assertFalse($draft->is_published);

        // Slug duplikat eksplisit ditolak
        $this->actingAs($this->editor)
            ->post(route('admin.trainings.store'), array_merge($payload, ['slug' => $training->slug, 'image' => null]))
            ->assertSessionHasErrors('slug');

        // Publik melihat yang published, tidak melihat draf
        $this->get(route('pelatihan.index'))
            ->assertOk()
            ->assertSee($training->title)
            ->assertDontSee($draft->slug);
        $this->get(route('pelatihan.show', $training->slug))->assertOk();
        $this->get(route('pelatihan.show', $draft->slug))->assertNotFound();

        // Pencarian whereLike
        $this->actingAs($this->editor)
            ->get(route('admin.trainings.index', ['q' => 'kegawatdaruratan']))
            ->assertOk()
            ->assertSee($training->title);

        // Update dengan gambar baru menghapus gambar lama
        $oldImage = $training->image_path;
        $newImage = UploadedFile::fake()->image('baru.png', 800, 600)->size(400);
        $this->actingAs($this->editor)
            ->put(route('admin.trainings.update', $training), array_merge($payload, [
                'title' => 'Pelatihan Kegawatdaruratan Lanjut',
                'slug' => $training->slug,
                'image' => $newImage,
            ]))
            ->assertRedirect(route('admin.trainings.index'));

        $training->refresh();
        $this->assertSame('Pelatihan Kegawatdaruratan Lanjut', $training->title);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($training->image_path);

        // Hapus membersihkan berkas gambar
        $latestImage = $training->image_path;
        $this->actingAs($this->editor)
            ->delete(route('admin.trainings.destroy', $training))
            ->assertRedirect(route('admin.trainings.index'));
        $this->assertDatabaseMissing('trainings', ['id' => $training->id]);
        Storage::disk('public')->assertMissing($latestImage);
    }

    public function test_validasi_aturan_pelatihan_dan_batas_ukuran_gambar_2mb(): void
    {
        $base = [
            'title' => 'Uji Validasi',
            'type' => Training::TYPE_PELATIHAN,
            'description' => 'Deskripsi uji',
            'organizer' => 'Akper',
            'location' => 'Kampus',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(12)->toDateString(),
            'registration_deadline' => now()->addDays(5)->toDateString(),
            'quota' => 10,
            'fee' => 100000,
        ];

        $this->actingAs($this->editor)
            ->post(route('admin.trainings.store'), array_merge($base, ['end_date' => now()->addDays(8)->toDateString()]))
            ->assertSessionHasErrors('end_date');

        $this->actingAs($this->editor)
            ->post(route('admin.trainings.store'), array_merge($base, ['registration_deadline' => now()->addDays(11)->toDateString()]))
            ->assertSessionHasErrors('registration_deadline');

        $this->actingAs($this->editor)
            ->post(route('admin.trainings.store'), array_merge($base, ['quota' => 0]))
            ->assertSessionHasErrors('quota');

        $this->actingAs($this->editor)
            ->post(route('admin.trainings.store'), array_merge($base, ['fee' => -500]))
            ->assertSessionHasErrors('fee');

        $tooLarge = UploadedFile::fake()->image('besar.jpg')->size(2500);
        $this->actingAs($this->editor)
            ->post(route('admin.trainings.store'), array_merge($base, ['image' => $tooLarge]))
            ->assertSessionHasErrors('image');
    }

    public function test_crud_berita_dan_pengumuman_oleh_editor(): void
    {
        $image = UploadedFile::fake()->image('berita.jpg')->size(300);

        $this->actingAs($this->editor)
            ->post(route('admin.posts.store', ['type' => 'berita']), [
                'title' => 'Berita Kampus Baru',
                'category' => 'Akademik',
                'excerpt' => 'Ringkasan singkat',
                'body' => "Paragraf pertama.\n\nParagraf kedua.",
                'image' => $image,
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.posts.index', ['type' => 'berita']));

        $berita = Post::query()->where('slug', 'berita-kampus-baru')->firstOrFail();
        $this->assertSame($this->editor->id, $berita->user_id);
        Storage::disk('public')->assertExists($berita->image_path);

        // Tidak bisa membuka berita lewat URL pengumuman
        $this->actingAs($this->editor)
            ->get(route('admin.posts.edit', ['type' => 'pengumuman', 'post' => $berita]))
            ->assertNotFound();

        // Tampil di halaman publik & detail dapat diakses
        $this->get(route('berita.index'))->assertOk()->assertSee('Berita Kampus Baru');
        $this->get(route('berita.show', $berita->slug))->assertOk()->assertSee('Paragraf kedua.');

        // Buat pengumuman
        $this->actingAs($this->editor)
            ->post(route('admin.posts.store', ['type' => 'pengumuman']), [
                'title' => 'Pengumuman Libur Ujian',
                'category' => 'Akademik',
                'excerpt' => 'Info libur',
                'body' => 'Isi pengumuman resmi.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.posts.index', ['type' => 'pengumuman']));

        $this->get(route('home'))->assertOk()->assertSee('Pengumuman Libur Ujian');
    }

    public function test_editor_ditolak_403_di_semua_modul_admin_only(): void
    {
        $slide = HeroSlide::factory()->create();
        $program = StudyProgram::factory()->create();
        $facility = Facility::factory()->create();
        $testimonial = Testimonial::factory()->create();
        $link = SiteLink::factory()->create();

        $forbiddenGets = [
            route('admin.hero-slides.index'),
            route('admin.pages.sambutan.edit'),
            route('admin.pages.visi-misi.edit'),
            route('admin.study-programs.index'),
            route('admin.facilities.index'),
            route('admin.testimonials.index'),
            route('admin.site-links.index'),
            route('admin.users.index'),
            route('admin.users.create'),
        ];

        foreach ($forbiddenGets as $url) {
            $this->actingAs($this->editor)->get($url)->assertForbidden();
        }

        $this->actingAs($this->editor)->delete(route('admin.hero-slides.destroy', $slide))->assertForbidden();
        $this->actingAs($this->editor)->delete(route('admin.study-programs.destroy', $program))->assertForbidden();
        $this->actingAs($this->editor)->delete(route('admin.facilities.destroy', $facility))->assertForbidden();
        $this->actingAs($this->editor)->delete(route('admin.testimonials.destroy', $testimonial))->assertForbidden();
        $this->actingAs($this->editor)->delete(route('admin.site-links.destroy', $link))->assertForbidden();
        $this->actingAs($this->editor)->delete(route('admin.users.destroy', $this->admin))->assertForbidden();
    }

    public function test_admin_crud_seluruh_modul_profil_dan_tampil_di_publik(): void
    {
        // Hero Slider
        $heroImg = UploadedFile::fake()->image('hero.jpg')->size(500);
        $this->actingAs($this->admin)->post(route('admin.hero-slides.store'), [
            'title' => 'Slide Baru Unggulan',
            'description' => 'Deskripsi slide baru',
            'caption_title' => 'Info',
            'caption_sub' => 'Sub',
            'caption_badge' => 'Baru',
            'sort_order' => 1,
            'image' => $heroImg,
            'is_published' => '1',
        ])->assertRedirect(route('admin.hero-slides.index'));

        // Sambutan & Visi Misi
        $portrait = UploadedFile::fake()->image('direktur.jpg')->size(300);
        $this->actingAs($this->admin)->put(route('admin.pages.sambutan.update'), [
            'title' => 'Sambutan Direktur',
            'name' => 'Dr. Uji Direktur',
            'position' => 'Direktur',
            'period' => '2026-2030',
            'content' => 'Selamat datang di kampus uji.',
            'image' => $portrait,
            'is_published' => '1',
        ])->assertRedirect(route('admin.pages.sambutan.edit'));

        $this->actingAs($this->admin)->put(route('admin.pages.visi-misi.update'), [
            'title' => 'Visi & Misi',
            'vision' => 'Visi Unggul Uji',
            'mission_text' => "Misi Pertama\nMisi Kedua",
            'is_published' => '1',
        ])->assertRedirect(route('admin.pages.visi-misi.edit'));

        // Program Studi
        $this->actingAs($this->admin)->post(route('admin.study-programs.store'), [
            'name' => 'Profesi Ners Uji',
            'icon' => 'school',
            'badge' => 'Baru',
            'badge_style' => 'success',
            'description' => 'Program profesi ners.',
            'meta_text' => "Durasi: 1 Tahun\nGelar: Ns.",
            'sort_order' => 1,
            'is_published' => '1',
        ])->assertRedirect(route('admin.study-programs.index'));

        // Fasilitas
        $facImg = UploadedFile::fake()->image('lab.jpg')->size(400);
        $this->actingAs($this->admin)->post(route('admin.facilities.store'), [
            'name' => 'Lab Simulasi Baru',
            'description' => 'Ruang simulasi klinis lengkap.',
            'featured' => '1',
            'sort_order' => 1,
            'image' => $facImg,
            'is_published' => '1',
        ])->assertRedirect(route('admin.facilities.index'));

        // Testimoni
        $this->actingAs($this->admin)->post(route('admin.testimonials.store'), [
            'name' => 'Alumni Uji',
            'role' => 'Perawat RS',
            'quote' => 'Sangat bermanfaat untuk karier.',
            'sort_order' => 1,
            'is_published' => '1',
        ])->assertRedirect(route('admin.testimonials.index'));

        // Tautan
        $this->actingAs($this->admin)->post(route('admin.site-links.store'), [
            'label' => 'Portal E-Learning',
            'href' => 'https://elearning.banuasehat.test',
            'sort_order' => 1,
            'is_published' => '1',
        ])->assertRedirect(route('admin.site-links.index'));

        // Cek seluruh konten tampil di publik
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Slide Baru Unggulan')
            ->assertSee('Dr. Uji Direktur')
            ->assertSee('Profesi Ners Uji')
            ->assertSee('Lab Simulasi Baru')
            ->assertSee('Alumni Uji')
            ->assertSee('Portal E-Learning');

        $this->get(route('profil'))
            ->assertOk()
            ->assertSee('Visi Unggul Uji')
            ->assertSee('Misi Kedua');

        $this->get(route('program-studi'))->assertOk()->assertSee('Profesi Ners Uji');
        $this->get(route('fasilitas'))->assertOk()->assertSee('Lab Simulasi Baru');

        $this->assertTrue(Page::query()->byKey(Page::KEY_VISI_MISI)->exists());
    }

    public function test_admin_crud_pengguna_dan_cegah_hapus_diri_sendiri(): void
    {
        $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'editor-baru@banuasehat.test',
            'role' => User::ROLE_EDITOR,
            'password' => 'kata-sandi-123',
            'password_confirmation' => 'kata-sandi-123',
        ])->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'editor-baru@banuasehat.test')->firstOrFail();
        $this->assertTrue(Hash::check('kata-sandi-123', $created->password));

        // Update tanpa ganti password
        $this->actingAs($this->admin)->put(route('admin.users.update', $created), [
            'name' => 'Editor Senior',
            'email' => 'editor-baru@banuasehat.test',
            'role' => User::ROLE_EDITOR,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $created->refresh();
        $this->assertSame('Editor Senior', $created->name);
        $this->assertTrue(Hash::check('kata-sandi-123', $created->password));

        // Admin tidak bisa menghapus dirinya sendiri
        $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);

        // Admin bisa menghapus pengguna lain
        $this->actingAs($this->admin)->delete(route('admin.users.destroy', $created))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_paginasi_admin_pelatihan(): void
    {
        Training::factory()->count(15)->upcoming()->create();

        $this->actingAs($this->admin)
            ->get(route('admin.trainings.index'))
            ->assertOk()
            ->assertSee('?page=2', false);
    }
}
