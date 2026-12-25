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
use Database\Seeders\EditorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_halaman_login_tersedia_dan_tidak_ada_registrasi_publik(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Panel Admin')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="_token"', false)
            ->assertDontSee('/register', false);

        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_admin_dapat_login_mengakses_dashboard_dan_logout(): void
    {
        $admin = $this->createAdmin();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'rahasia-admin-123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($admin->name)
            ->assertSee('Admin');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_kredensial_salah_ditolak(): void
    {
        $admin = $this->createAdmin();

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'kata-sandi-salah',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_percobaan_login_gagal_dibatasi_lima_kali(): void
    {
        $admin = $this->createAdmin();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'email' => $admin->email,
                'password' => 'salah-'.$i,
            ])->assertRedirect();
        }

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'rahasia-admin-123',
        ])->assertStatus(429)->assertHeader('Retry-After');

        $this->assertGuest();
    }

    public function test_login_berhasil_mengosongkan_penghitung_kegagalan(): void
    {
        $admin = $this->createAdmin();
        $credentials = ['email' => $admin->email, 'password' => 'rahasia-admin-123'];

        for ($i = 0; $i < 4; $i++) {
            $this->post(route('login.store'), [
                'email' => $admin->email,
                'password' => 'salah-'.$i,
            ])->assertRedirect();
        }

        $this->post(route('login.store'), $credentials)->assertRedirect(route('admin.dashboard'));
        $this->post(route('logout'));

        for ($i = 0; $i < 4; $i++) {
            $this->post(route('login.store'), [
                'email' => $admin->email,
                'password' => 'salah-lagi-'.$i,
            ])->assertRedirect();
        }

        $this->post(route('login.store'), $credentials)->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_batas_permintaan_login_per_ip_diterapkan(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $this->post(route('login.store'), [
                'email' => 'tidak-ada-'.$i.'@banuasehat.test',
                'password' => 'rahasia',
            ])->assertRedirect();
        }

        $this->post(route('login.store'), [
            'email' => 'tidak-ada-21@banuasehat.test',
            'password' => 'rahasia',
        ])->assertStatus(429);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_pengguna_terautentikasi_tidak_dapat_membuka_halaman_login(): void
    {
        $this->actingAs($this->createAdmin())
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_editor_mendapat_403_pada_manajemen_pengguna(): void
    {
        $editor = $this->createEditor();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->assertTrue(Gate::forUser($editor)->denies('viewAny', User::class));
        $this->assertTrue(Gate::forUser($editor)->denies('view', new User()));
        $this->assertTrue(Gate::forUser($editor)->denies('create', User::class));
    }

    public function test_admin_diizinkan_mengakses_manajemen_pengguna(): void
    {
        $admin = $this->createAdmin();
        $editor = $this->createEditor();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($editor->email);

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
    }

    public function test_editor_dapat_login_dan_mengakses_dashboard(): void
    {
        $editor = $this->createEditor();

        $this->post(route('login.store'), [
            'email' => $editor->email,
            'password' => 'rahasia-editor-123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Editor')
            ->assertDontSee(route('admin.users.index'), false);
    }

    public function test_policy_memisahkan_akses_admin_dan_editor(): void
    {
        $admin = $this->createAdmin();
        $editor = $this->createEditor();

        foreach ([Post::class, Training::class] as $model) {
            $instance = new $model;
            foreach (['viewAny', 'view', 'create', 'update', 'delete'] as $ability) {
                $subject = in_array($ability, ['viewAny', 'create'], true) ? $model : $instance;
                $this->assertTrue(Gate::forUser($admin)->allows($ability, $subject));
                $this->assertTrue(Gate::forUser($editor)->allows($ability, $subject));
            }
        }

        $adminOnly = [User::class, Page::class, StudyProgram::class, Facility::class, HeroSlide::class, Testimonial::class, SiteLink::class];
        foreach ($adminOnly as $model) {
            $instance = new $model;
            foreach (['viewAny', 'view', 'create', 'update', 'delete'] as $ability) {
                $subject = in_array($ability, ['viewAny', 'create'], true) ? $model : $instance;
                $this->assertTrue(Gate::forUser($admin)->allows($ability, $subject), "Admin harus diizinkan: {$model} {$ability}");
                $this->assertTrue(Gate::forUser($editor)->denies($ability, $subject), "Editor harus ditolak: {$model} {$ability}");
            }
        }
    }

    public function test_akun_editor_contoh_diambil_dari_config_env(): void
    {
        $config = require config_path('editor.php');
        $this->assertSame(env('EDITOR_EMAIL'), $config['email']);
        $this->assertSame(env('EDITOR_PASSWORD'), $config['password']);

        $source = file_get_contents(config_path('editor.php'));
        $this->assertStringContainsString("env('EDITOR_EMAIL')", $source);
        $this->assertStringContainsString("env('EDITOR_PASSWORD')", $source);

        config(['editor.email' => 'editor-kustom@banuasehat.ac.id', 'editor.password' => 'kata-sandi-editor-uji']);
        (new EditorSeeder)->run();

        $editor = User::query()->where('email', 'editor-kustom@banuasehat.ac.id')->firstOrFail();
        $this->assertTrue($editor->isEditor());
        $this->assertTrue(Hash::check('kata-sandi-editor-uji', $editor->password));
        $this->assertNotSame('kata-sandi-editor-uji', $editor->password);
    }

    private function createAdmin(): User
    {
        return User::factory()->admin()->create([
            'name' => 'Admin Uji',
            'password' => 'rahasia-admin-123',
        ]);
    }

    private function createEditor(): User
    {
        return User::factory()->editor()->create([
            'name' => 'Editor Uji',
            'password' => 'rahasia-editor-123',
        ]);
    }
}
