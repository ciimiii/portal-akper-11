<?php

namespace Tests\Feature;

use App\Models\Training;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingModuleTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        $today = Carbon::today();

        return array_merge([
            'title' => 'Pelatihan Kegawatdaruratan BTCLS',
            'slug' => '',
            'type' => Training::TYPE_PELATIHAN,
            'description' => 'Materi pelatihan dan simulasi klinis lengkap.',
            'organizer' => 'Akper Banua Sehat',
            'location' => 'Aula Kampus Banua Sehat',
            'start_date' => $today->copy()->addDays(10)->toDateString(),
            'end_date' => $today->copy()->addDays(12)->toDateString(),
            'registration_deadline' => $today->copy()->addDays(5)->toDateString(),
            'quota' => 25,
            'fee' => 1500000,
            'certificate_name' => 'Sertifikat BTCLS',
            'contact' => 'pelatihan@banuasehat.test',
            'is_published' => '1',
        ], $overrides);
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.trainings.index'))->assertRedirect(route('login'));
        $this->get(route('admin.trainings.create'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    }

    public function test_admin_bisa_menambah_pelatihan(): void
    {
        $admin = User::factory()->admin()->create();
        $payload = $this->validPayload([
            'title' => 'Pelatihan Keperawatan Luka Modern',
            'type' => Training::TYPE_SERTIFIKASI,
            'quota' => 30,
            'fee' => 0,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.trainings.store'), $payload)
            ->assertRedirect(route('admin.trainings.index'));

        $this->assertDatabaseHas('trainings', [
            'title' => 'Pelatihan Keperawatan Luka Modern',
            'slug' => 'pelatihan-keperawatan-luka-modern',
            'type' => Training::TYPE_SERTIFIKASI,
            'quota' => 30,
            'fee' => 0,
            'is_published' => true,
        ]);
    }

    public function test_end_date_sebelum_start_date_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        $today = Carbon::today();

        $this->actingAs($admin)
            ->from(route('admin.trainings.create'))
            ->post(route('admin.trainings.store'), $this->validPayload([
                'start_date' => $today->copy()->addDays(10)->toDateString(),
                'end_date' => $today->copy()->addDays(9)->toDateString(),
            ]))
            ->assertRedirect(route('admin.trainings.create'))
            ->assertSessionHasErrors('end_date');

        $this->assertDatabaseCount('trainings', 0);
    }

    public function test_validasi_registration_deadline_quota_dan_fee(): void
    {
        $admin = User::factory()->admin()->create();
        $today = Carbon::today();

        $this->actingAs($admin)
            ->post(route('admin.trainings.store'), $this->validPayload([
                'start_date' => $today->copy()->addDays(10)->toDateString(),
                'registration_deadline' => $today->copy()->addDays(11)->toDateString(),
            ]))
            ->assertSessionHasErrors('registration_deadline');

        $this->actingAs($admin)
            ->post(route('admin.trainings.store'), $this->validPayload(['quota' => 0]))
            ->assertSessionHasErrors('quota');

        $this->actingAs($admin)
            ->post(route('admin.trainings.store'), $this->validPayload(['fee' => -1]))
            ->assertSessionHasErrors('fee');

        // Nilai batas sah: deadline == start_date, quota == 1, fee == 0
        $this->actingAs($admin)
            ->post(route('admin.trainings.store'), $this->validPayload([
                'start_date' => $today->copy()->addDays(10)->toDateString(),
                'end_date' => $today->copy()->addDays(10)->toDateString(),
                'registration_deadline' => $today->copy()->addDays(10)->toDateString(),
                'quota' => 1,
                'fee' => 0,
            ]))
            ->assertRedirect(route('admin.trainings.index'));

        $this->assertDatabaseCount('trainings', 1);
    }

    public function test_pelatihan_draf_tidak_tampil_di_halaman_publik(): void
    {
        $published = Training::factory()->upcoming()->create([
            'title' => 'Pelatihan Terbit Resmi',
            'slug' => 'pelatihan-terbit-resmi',
            'is_published' => true,
        ]);

        $draft = Training::factory()->upcoming()->draft()->create([
            'title' => 'Pelatihan Rahasia Draf',
            'slug' => 'pelatihan-rahasia-draf',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);

        $this->get(route('pelatihan.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);

        $this->get(route('pelatihan.show', $published->slug))->assertOk();
        $this->get(route('pelatihan.show', $draft->slug))->assertNotFound();
    }

    public function test_dua_judul_sama_menghasilkan_slug_berbeda(): void
    {
        $admin = User::factory()->admin()->create();
        $title = 'Pelatihan Perawatan Luka Dasar';

        $this->actingAs($admin)
            ->post(route('admin.trainings.store'), $this->validPayload(['title' => $title]))
            ->assertRedirect(route('admin.trainings.index'));

        $this->actingAs($admin)
            ->post(route('admin.trainings.store'), $this->validPayload(['title' => $title]))
            ->assertRedirect(route('admin.trainings.index'));

        $slugs = Training::query()
            ->where('title', $title)
            ->orderBy('id')
            ->pluck('slug')
            ->all();

        $this->assertCount(2, $slugs);
        $this->assertNotSame($slugs[0], $slugs[1]);
        $this->assertSame('pelatihan-perawatan-luka-dasar', $slugs[0]);
        $this->assertSame('pelatihan-perawatan-luka-dasar-2', $slugs[1]);
    }

    public function test_status_dihitung_dari_tanggal_dan_filter_jenis_status_berfungsi(): void
    {
        $admin = User::factory()->admin()->create();

        $upcoming = Training::factory()->upcoming()->create([
            'title' => 'Program Akan Datang Unik',
            'type' => Training::TYPE_SERTIFIKASI,
        ]);
        $ongoing = Training::factory()->ongoing()->create([
            'title' => 'Program Berlangsung Unik',
            'type' => Training::TYPE_PELATIHAN,
        ]);
        $completed = Training::factory()->completed()->create([
            'title' => 'Program Selesai Unik',
            'type' => Training::TYPE_SERTIFIKASI,
        ]);

        $this->assertSame(Training::STATUS_UPCOMING, $upcoming->status);
        $this->assertSame(Training::STATUS_ONGOING, $ongoing->status);
        $this->assertSame(Training::STATUS_COMPLETED, $completed->status);

        // Filter publik berdasarkan jenis & status (termasuk spasi "akan datang")
        $this->get(route('pelatihan.index', ['jenis' => 'sertifikasi', 'status' => 'akan datang']))
            ->assertOk()
            ->assertSee($upcoming->title)
            ->assertDontSee($ongoing->title)
            ->assertDontSee($completed->title);

        $this->get(route('pelatihan.index', ['status' => 'berlangsung']))
            ->assertOk()
            ->assertSee($ongoing->title)
            ->assertDontSee($upcoming->title)
            ->assertDontSee($completed->title);

        $this->get(route('pelatihan.index', ['status' => 'selesai']))
            ->assertOk()
            ->assertSee($completed->title)
            ->assertDontSee($upcoming->title)
            ->assertDontSee($ongoing->title);

        // Filter admin juga mendukung status dengan spasi
        $this->actingAs($admin)
            ->get(route('admin.trainings.index', ['jenis' => 'sertifikasi', 'status' => 'akan datang']))
            ->assertOk()
            ->assertSee($upcoming->title)
            ->assertDontSee($ongoing->title)
            ->assertDontSee($completed->title);
    }

    public function test_editor_ditolak_403_di_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.users.create'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.users.store'), [
                'name' => 'Coba Tambah',
                'email' => 'coba@banuasehat.test',
                'role' => User::ROLE_EDITOR,
                'password' => 'rahasia-123',
                'password_confirmation' => 'rahasia-123',
            ])
            ->assertForbidden();
    }
}
