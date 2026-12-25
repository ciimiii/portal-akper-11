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
use Database\Seeders\AdminSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\MySqlConnection;
use Illuminate\Database\PostgresConnection;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Grammars\MySqlGrammar;
use Illuminate\Database\Schema\Grammars\PostgresGrammar;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Mockery;
use PDO;
use PDOStatement;
use RuntimeException;
use Tests\TestCase;

class Stage1DataLayerTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_tabel_dan_kolom_prd_tersedia(): void
    {
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasColumn('users', 'role'));

        $expected = [
            'posts' => ['user_id', 'type', 'title', 'slug', 'category', 'excerpt', 'body', 'image_path', 'published_at', 'views', 'is_published'],
            'pages' => ['key', 'title', 'content', 'meta', 'is_published'],
            'study_programs' => ['name', 'slug', 'icon', 'badge', 'badge_style', 'description', 'meta', 'sort_order', 'is_published'],
            'facilities' => ['name', 'slug', 'description', 'image_path', 'icon', 'featured', 'sort_order', 'is_published'],
            'hero_slides' => ['title', 'description', 'image_path', 'caption_title', 'caption_sub', 'caption_badge', 'sort_order', 'is_published'],
            'testimonials' => ['quote', 'name', 'role', 'sort_order', 'is_published'],
            'site_links' => ['label', 'href', 'sort_order', 'is_published'],
            'trainings' => ['title', 'slug', 'type', 'description', 'organizer', 'location', 'start_date', 'end_date', 'registration_deadline', 'quota', 'fee', 'certificate_name', 'contact', 'image_path', 'is_published'],
        ];

        foreach ($expected as $table => $columns) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ada");
            foreach ($columns as $column) {
                $this->assertTrue(Schema::hasColumn($table, $column), "Kolom {$table}.{$column} tidak ada");
            }
        }
    }

    public function test_akun_admin_awal_diambil_dari_config_env(): void
    {
        $config = require config_path('admin.php');
        $this->assertSame(env('ADMIN_EMAIL'), $config['email']);
        $this->assertSame(env('ADMIN_PASSWORD'), $config['password']);

        $source = file_get_contents(config_path('admin.php'));
        $this->assertStringContainsString("env('ADMIN_EMAIL')", $source);
        $this->assertStringContainsString("env('ADMIN_PASSWORD')", $source);

        config(['admin.email' => 'admin-kustom@banuasehat.ac.id', 'admin.password' => 'rahasia-uji-123']);
        (new AdminSeeder)->run();

        $admin = User::query()->where('email', 'admin-kustom@banuasehat.ac.id')->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isEditor());
        $this->assertTrue(Hash::check('rahasia-uji-123', $admin->password));
        $this->assertNotSame('rahasia-uji-123', $admin->password);
    }

    public function test_seeder_menolak_kredensial_admin_kosong(): void
    {
        config(['admin.email' => null, 'admin.password' => null]);

        $this->expectException(RuntimeException::class);
        (new AdminSeeder)->run();
    }

    public function test_seeder_mengisi_konten_dan_relasi_berfungsi(): void
    {
        config(['admin.email' => 'admin-seeder@banuasehat.ac.id', 'admin.password' => 'kata-sandi-uji']);
        (new DatabaseSeeder)->run();

        $this->assertSame(1, User::query()->where('role', User::ROLE_ADMIN)->count());
        $this->assertSame(1, User::query()->where('role', User::ROLE_EDITOR)->count());
        $this->assertSame(2, HeroSlide::query()->published()->ordered()->count());
        $this->assertSame(2, Page::query()->published()->count());
        $this->assertSame(2, StudyProgram::query()->published()->ordered()->count());
        $this->assertSame(5, Facility::query()->published()->ordered()->count());
        $this->assertSame(3, Testimonial::query()->published()->ordered()->count());
        $this->assertSame(4, SiteLink::query()->published()->ordered()->count());
        $this->assertSame(4, Post::query()->published()->ofType(Post::TYPE_BERITA)->count());
        $this->assertSame(3, Post::query()->published()->ofType(Post::TYPE_PENGUMUMAN)->count());
        $this->assertSame(1, Post::query()->where('is_published', false)->count());
        $this->assertSame(6, Training::query()->published()->count());
        $this->assertSame(1, Training::query()->where('is_published', false)->count());

        $post = Post::query()->where('slug', 'wisuda-angkatan-xii-148-perawat-muda-resmi-dilantik')->firstOrFail();
        $this->assertTrue($post->author->isEditor());
        $this->assertGreaterThan(0, $post->author->posts()->count());

        $sambutan = Page::query()->byKey(Page::KEY_SAMBUTAN)->firstOrFail();
        $this->assertIsArray($sambutan->meta);
        $this->assertArrayHasKey('name', $sambutan->meta);
    }

    public function test_factory_dan_scope_pelatihan_memenuhi_aturan_prd(): void
    {
        $trainings = Training::factory()->count(12)->create();
        foreach ($trainings as $training) {
            $this->assertGreaterThanOrEqual($training->start_date, $training->end_date);
            $this->assertLessThanOrEqual($training->start_date, $training->registration_deadline);
            $this->assertGreaterThanOrEqual(1, $training->quota);
            $this->assertGreaterThanOrEqual(0, $training->fee);
        }

        Training::query()->delete();
        Training::factory()->count(2)->upcoming()->create();
        Training::factory()->ongoing()->create();
        Training::factory()->completed()->create();
        Training::factory()->draft()->create();

        $this->assertSame(2, Training::query()->published()->withStatus(Training::STATUS_UPCOMING)->count());
        $this->assertSame(1, Training::query()->withStatus('berlangsung')->count());
        $this->assertSame(1, Training::query()->withStatus('selesai')->count());
        $this->assertSame(2, Training::query()->nearest()->count());
        $this->assertSame(4, Training::query()->published()->count());
        $this->assertTrue(Training::factory()->upcoming()->make()->registration_open);
        $this->assertFalse(Training::factory()->completed()->make()->registration_open);
    }

    public function test_aturan_validasi_pelatihan_menolak_data_invalid(): void
    {
        $valid = [
            'title' => 'BTCLS',
            'slug' => 'plt-uji-01',
            'type' => Training::TYPE_SERTIFIKASI,
            'description' => 'Deskripsi pelatihan',
            'organizer' => 'Akper Banua Sehat',
            'location' => 'Kampus',
            'start_date' => '2027-01-12',
            'end_date' => '2027-01-16',
            'registration_deadline' => '2027-01-05',
            'quota' => 30,
            'fee' => 2250000,
            'is_published' => true,
        ];

        $this->assertTrue(Validator::make($valid, Training::validationRules())->passes());

        $invalidCases = [
            ['end_date' => '2027-01-10'],
            ['registration_deadline' => '2027-01-13'],
            ['quota' => 0],
            ['fee' => -1],
            ['type' => 'tidak-dikenal'],
        ];

        foreach ($invalidCases as $overrides) {
            $validator = Validator::make(array_merge($valid, $overrides), Training::validationRules());
            $this->assertTrue($validator->fails(), 'Validasi harus gagal untuk: '.json_encode($overrides));
        }
    }

    public function test_migrasi_dikompilasi_untuk_grammar_mysql_dan_postgresql(): void
    {
        $files = glob(database_path('migrations/*.php'));
        $this->assertNotEmpty($files);
        $originalSchema = Schema::getFacadeRoot();

        try {
            foreach (['mysql', 'pgsql'] as $driver) {
                $statements = [];
                $statement = Mockery::mock(PDOStatement::class);
                $statement->shouldReceive('execute')->andReturn(true);
                $pdo = Mockery::mock(PDO::class);
                $pdo->shouldReceive('prepare')->andReturnUsing(function (string $sql) use (&$statements, $statement) {
                    $statements[] = $sql;

                    return $statement;
                });
                $pdo->shouldReceive('lastInsertId')->andReturn('1');
                $pdo->shouldReceive('getAttribute')->andReturn('8.0.30');

                $connection = $driver === 'mysql'
                    ? new MySqlConnection($pdo, '', '', [])
                    : new PostgresConnection($pdo, '', '', ['schema' => 'public']);
                $grammar = $driver === 'mysql'
                    ? new MySqlGrammar($connection)
                    : new PostgresGrammar($connection);
                $connection->setSchemaGrammar($grammar);
                Schema::swap($connection->getSchemaBuilder());

                foreach ($files as $file) {
                    (require $file)->up();
                }

                $ddl = implode("\n", $statements);
                $this->assertMatchesRegularExpression('/create table [`"]?trainings[`"]?/i', $ddl);
                $this->assertStringContainsString('registration_deadline', $ddl);
                $this->assertStringNotContainsString(' after ', strtolower($ddl));
                $this->assertStringNotContainsString('enum(', strtolower($ddl));
                $this->assertGreaterThanOrEqual(14, count($statements));
            }
        } finally {
            Schema::swap($originalSchema);
        }
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
