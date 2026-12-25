<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\Training;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PortalContentSeeder extends Seeder
{
    public function run(): void
    {
        $editor = User::query()->where('role', User::ROLE_EDITOR)->first()
            ?? User::query()->firstOrCreate(
                ['email' => 'editor@banuasehat.test'],
                [
                    'name' => 'Editor Konten',
                    'password' => Hash::make(Str::random(32)),
                    'role' => User::ROLE_EDITOR,
                    'email_verified_at' => now(),
                ],
            );

        $this->upsertRows(HeroSlide::class, $this->heroSlides(), 'title');
        $this->upsertRows(Page::class, $this->pages(), 'key');
        $this->upsertRows(StudyProgram::class, $this->studyPrograms(), 'slug');
        $this->upsertRows(Facility::class, $this->facilities(), 'slug');
        $this->upsertRows(Testimonial::class, $this->testimonials(), 'name');
        $this->upsertRows(SiteLink::class, $this->siteLinks(), 'label');
        $this->upsertRows(Post::class, $this->posts($editor->id), 'slug');
        $this->upsertRows(Training::class, $this->trainings(), 'slug');
    }

    /** @param class-string<\Illuminate\Database\Eloquent\Model> $model */
    private function upsertRows(string $model, array $rows, string $keyColumn): void
    {
        foreach ($rows as $row) {
            $model::query()->updateOrCreate([$keyColumn => $row[$keyColumn]], $row);
        }
    }

    /** @return array<int, array<string, mixed>> */
    private function heroSlides(): array
    {
        return [
            [
                'title' => 'Mencetak Tenaga Keperawatan Profesional dan Humanis',
                'description' => 'Akademi Keperawatan Banua Sehat menyelenggarakan pendidikan vokasi keperawatan serta pelatihan sertifikasi klinis berstandar nasional bagi mahasiswa dan praktisi kesehatan.',
                'image_path' => 'images/hero_kampus.jpg',
                'caption_title' => 'Penerimaan Mahasiswa Baru TA 2027/2028',
                'caption_sub' => 'Gelombang I dibuka hingga 31 Maret 2027',
                'caption_badge' => 'Info PMB',
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'title' => 'Pusat Pelatihan & Sertifikasi Klinis Terakreditasi',
                'description' => 'Tingkatkan kompetensi kegawatdaruratan, perawatan luka modern, dan keselamatan pasien melalui pelatihan intensif bersama instruktur praktisi rumah sakit.',
                'image_path' => 'images/hero_praktik.jpg',
                'caption_title' => 'Pelatihan BTCLS Gelombang Januari 2027',
                'caption_sub' => 'Tersedia sertifikat resmi Kemenkes RI (40 JPL)',
                'caption_badge' => 'Info Pelatihan',
                'sort_order' => 2,
                'is_published' => true,
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function pages(): array
    {
        $greeting = 'Selamat datang di portal resmi Akademi Keperawatan Banua Sehat. Kami terus memperkuat kurikulum berbasis praktik klinis, laboratorium simulasi modern, serta program pelatihan sertifikasi bagi tenaga kesehatan agar lulusan kami siap melayani masyarakat dengan kompetensi tinggi dan ketulusan hati.';
        $vision = 'Menjadi akademi keperawatan vokasi yang unggul, berakreditasi nasional, dan berkontribusi pada peningkatan mutu layanan kesehatan di Kalimantan Selatan.';

        return [
            [
                'key' => Page::KEY_SAMBUTAN,
                'title' => 'Sambutan Direktur',
                'content' => $greeting,
                'meta' => [
                    'name' => 'Ns. Hj. Siti Rahmawati, S.Kep., M.Kes.',
                    'position' => 'Direktur Akademi Keperawatan Banua Sehat',
                    'period' => 'Periode 2024 – 2028',
                    'portrait_path' => 'images/direktur_portrait.jpg',
                ],
                'is_published' => true,
            ],
            [
                'key' => Page::KEY_VISI_MISI,
                'title' => 'Visi & Misi',
                'content' => $vision,
                'meta' => [
                    'vision' => $vision,
                    'mission' => [
                        'Menyelenggarakan pendidikan keperawatan vokasi berbasis kompetensi dan praktik klinis yang beretika.',
                        'Mengembangkan laboratorium simulasi serta kerja sama wahana praktik dengan rumah sakit mitra.',
                        'Menyelenggarakan pelatihan dan sertifikasi keperawatan berstandar nasional bagi mahasiswa, alumni, dan praktisi.',
                        'Mendorong pengabdian masyarakat dan riset terapan di bidang keperawatan komunitas.',
                    ],
                ],
                'is_published' => true,
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function studyPrograms(): array
    {
        return [
            [
                'name' => 'Diploma III (D3) Keperawatan',
                'slug' => 'diploma-iii-d3-keperawatan',
                'icon' => 'school',
                'badge' => 'Akreditasi Baik Sekali',
                'badge_style' => 'success',
                'description' => 'Menyiapkan perawat vokasi terampil dengan penguasaan asuhan keperawatan medikal bedah, anak, maternitas, dan komunitas selama 6 semester.',
                'meta' => ['Durasi: 3 Tahun (112 SKS)', 'Gelar: A.Md.Kep.'],
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'name' => 'Program Sertifikasi & Pelatihan Klinis',
                'slug' => 'program-sertifikasi-pelatihan-klinis',
                'icon' => 'verified',
                'badge' => 'Pusat Pelatihan Resmi',
                'badge_style' => 'tint',
                'description' => 'Unit pelatihan berkelanjutan bagi alumni dan perawat rumah sakit meliputi BTCLS, Wound Care, PPI, dan Keperawatan ICU Dasar.',
                'meta' => ['Sertifikat Resmi Kemenkes', 'Terbuka untuk Umum'],
                'sort_order' => 2,
                'is_published' => true,
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function facilities(): array
    {
        return [
            [
                'name' => 'Laboratorium Keperawatan Terpadu (Mini Hospital)',
                'slug' => 'laboratorium-keperawatan-terpadu',
                'description' => 'Simulasi ruang rawat inap, ruang bersalin, dan IGD dengan manekin interaktif berteknologi tinggi.',
                'image_path' => 'images/fasilitas_lab.jpg',
                'icon' => null,
                'featured' => true,
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'name' => 'Perpustakaan & E-Journal',
                'slug' => 'perpustakaan-dan-e-journal',
                'description' => 'Lebih dari 6.500 koleksi buku keperawatan dan akses jurnal ilmiah nasional maupun internasional.',
                'image_path' => null,
                'icon' => 'menu_book',
                'featured' => false,
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'name' => 'Lab CBT Uji Kompetensi',
                'slug' => 'lab-cbt-uji-kompetensi',
                'description' => '60 unit komputer terstandar untuk latihan Try Out UKOM Nasional dan ujian semester berbasis komputer.',
                'image_path' => null,
                'icon' => 'computer',
                'featured' => false,
                'sort_order' => 3,
                'is_published' => true,
            ],
            [
                'name' => 'Lab Anatomi & Biomedik',
                'slug' => 'lab-anatomi-dan-biomedik',
                'description' => 'Sarana praktikum anatomi, fisiologi, dan mikrobiologi lengkap bagi mahasiswa tingkat awal.',
                'image_path' => null,
                'icon' => 'biotech',
                'featured' => false,
                'sort_order' => 4,
                'is_published' => true,
            ],
            [
                'name' => 'Asrama & Ruang Mahasiswa',
                'slug' => 'asrama-dan-ruang-mahasiswa',
                'description' => 'Fasilitas asrama terpadu yang aman, nyaman, dan dekat dengan area perkuliahan utama.',
                'image_path' => null,
                'icon' => 'groups',
                'featured' => false,
                'sort_order' => 5,
                'is_published' => true,
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function testimonials(): array
    {
        return [
            [
                'quote' => 'Pembekalan praktik laboratorium di Akper Banua Sehat sangat membantu saya beradaptasi cepat saat bertugas di ruang IGD.',
                'name' => 'Ns. Ahmad Fauzi, A.Md.Kep.',
                'role' => 'Alumni 2023 • Perawat IGD RSUD Banjarbaru',
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'quote' => 'Pelatihan BTCLS-nya sangat terstruktur, instruktur ramah dan sabar membimbing simulasi kasus gawat darurat.',
                'name' => 'Dewi Kartika Sari, S.Kep.',
                'role' => 'Peserta Pelatihan BTCLS • Klinik Medika Utama',
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'quote' => 'Lulusan Banua Sehat memiliki etika komunikasi pasien yang baik dan ketelitian klinis yang sangat dapat diandalkan.',
                'name' => 'dr. Hendra Wijaya, MARS',
                'role' => 'Kepala Bidang Keperawatan • RS Mitra Sehat',
                'sort_order' => 3,
                'is_published' => true,
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteLinks(): array
    {
        $rows = [];
        foreach ([
            'Sistem Informasi Akademik (SIAKAD)',
            'Perpustakaan Digital',
            'Penerimaan Mahasiswa Baru',
            'Panel Admin Pelatihan',
        ] as $index => $label) {
            $rows[] = [
                'label' => $label,
                'href' => '#',
                'sort_order' => $index + 1,
                'is_published' => true,
            ];
        }

        return $rows;
    }

    /** @return array<int, array<string, mixed>> */
    private function posts(int $editorId): array
    {
        $today = Carbon::today();

        return [
            [
                'user_id' => $editorId,
                'type' => Post::TYPE_BERITA,
                'category' => 'Akademik',
                'slug' => 'wisuda-angkatan-xii-148-perawat-muda-resmi-dilantik',
                'title' => 'Wisuda Angkatan XII: 148 Perawat Muda Resmi Dilantik dan Siap Mengabdi',
                'excerpt' => 'Seluruh lulusan telah lulus Uji Kompetensi Nasional dengan tingkat kelulusan 98,6%.',
                'body' => "BANJARBARU — Akademi Keperawatan Banua Sehat resmi melantik sebanyak 148 lulusan Program Studi Diploma III Keperawatan Angkatan XII.\n\nDirektur Akper Banua Sehat menyampaikan bahwa seluruh wisudawan telah mengikuti Uji Kompetensi Nasional dengan tingkat kelulusan 98,6 persen serta dibekali sertifikasi BTCLS.\n\nSejumlah rumah sakit mitra turut hadir melakukan rekrutmen langsung bagi lulusan terbaik.",
                'image_path' => 'images/berita_wisuda.jpg',
                'published_at' => $today->copy()->subDays(5),
                'views' => 412,
                'is_published' => true,
            ],
            [
                'user_id' => $editorId,
                'type' => Post::TYPE_BERITA,
                'category' => 'Kerja Sama',
                'slug' => 'penandatanganan-mou-praktik-klinik-dengan-rsud-ulin',
                'title' => 'Penandatanganan MoU Praktik Klinik dengan RSUD Ulin',
                'excerpt' => 'Memperluas wahana praktik mahasiswa semester akhir di unit perawatan intensif dan gawat darurat.',
                'body' => "BANJARBARU — Akademi Keperawatan Banua Sehat dan RSUD Ulin menandatangani perjanjian kerja sama penyelenggaraan praktik klinik.\n\nKerja sama ini membuka kesempatan pendampingan langsung di unit perawatan intensif, gawat darurat, dan ruang bersalin.",
                'image_path' => 'images/hero_praktik.jpg',
                'published_at' => $today->copy()->subDays(11),
                'views' => 286,
                'is_published' => true,
            ],
            [
                'user_id' => $editorId,
                'type' => Post::TYPE_BERITA,
                'category' => 'Kemahasiswaan',
                'slug' => 'simulasi-tanggap-darurat-bencana-oleh-hmj-keperawatan',
                'title' => 'Simulasi Tanggap Darurat Bencana oleh HMJ Keperawatan',
                'excerpt' => 'Ratusan mahasiswa mengikuti pelatihan pertolongan pertama dan triase lapangan.',
                'body' => "BANJAR — Himpunan Mahasiswa Jurusan Keperawatan menggelar simulasi tanggap darurat bencana yang melibatkan ratusan mahasiswa.\n\nKegiatan mencakup penilaian awal korban, sistem triase lapangan, serta koordinasi evakuasi.",
                'image_path' => 'images/pelatihan_btcls.jpg',
                'published_at' => $today->copy()->subDays(20),
                'views' => 198,
                'is_published' => true,
            ],
            [
                'user_id' => $editorId,
                'type' => Post::TYPE_BERITA,
                'category' => 'Akademik',
                'slug' => 'akper-banua-sehat-raih-penghargaan-kampus-vokasi-terbaik',
                'title' => 'Akper Banua Sehat Raih Penghargaan Kampus Vokasi Terbaik',
                'excerpt' => 'Penghargaan diberikan atas kontribusi dalam pendidikan keperawatan berbasis praktik klinis.',
                'body' => "BANJARBARU — Akademi Keperawatan Banua Sehat menerima penghargaan Kampus Vokasi Terbaik kategori layanan kesehatan.\n\nPenilaian didasarkan pada tingkat kelulusan uji kompetensi, mutu laboratorium simulasi, serta serapan lulusan.",
                'image_path' => 'images/hero_kampus.jpg',
                'published_at' => $today->copy()->subDays(27),
                'views' => 341,
                'is_published' => true,
            ],
            [
                'user_id' => $editorId,
                'type' => Post::TYPE_PENGUMUMAN,
                'category' => 'Akademik',
                'slug' => 'jadwal-pengisian-krs-semester-genap-2026-2027',
                'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'excerpt' => 'Dibuka mulai 4 Januari hingga 15 Januari 2027 melalui SIAKAD.',
                'body' => "Pengisian Kartu Rencana Studi (KRS) Semester Genap dibuka mulai 4 Januari hingga 15 Januari.\n\nMahasiswa wajib berkonsultasi dengan dosen wali sebelum menyetujui KRS.",
                'image_path' => null,
                'published_at' => $today->copy()->subDays(2),
                'views' => 520,
                'is_published' => true,
            ],
            [
                'user_id' => $editorId,
                'type' => Post::TYPE_PENGUMUMAN,
                'category' => 'Akademik',
                'slug' => 'libur-akademik-hari-raya-natal-dan-tahun-baru',
                'title' => 'Libur Akademik Hari Raya Natal & Tahun Baru',
                'excerpt' => 'Layanan administrasi kembali aktif pada 2 Januari 2027.',
                'body' => "Aktivitas perkuliahan dan layanan administrasi kampus diliburkan dalam rangka Hari Raya Natal dan Tahun Baru.\n\nLayanan administrasi kembali aktif pada 2 Januari.",
                'image_path' => null,
                'published_at' => $today->copy()->subDays(7),
                'views' => 389,
                'is_published' => true,
            ],
            [
                'user_id' => $editorId,
                'type' => Post::TYPE_PENGUMUMAN,
                'category' => 'Kemahasiswaan',
                'slug' => 'pendaftaran-beasiswa-prestasi-yayasan-banua-sehat',
                'title' => 'Pendaftaran Beasiswa Prestasi Yayasan Banua Sehat',
                'excerpt' => 'Berkas diterima bagian kemahasiswaan paling lambat 20 Januari 2027.',
                'body' => "Yayasan Banua Sehat membuka pendaftaran Beasiswa Prestasi bagi mahasiswa aktif dengan indeks prestasi minimal 3,50.\n\nBerkas persyaratan diserahkan ke bagian kemahasiswaan.",
                'image_path' => null,
                'published_at' => $today->copy()->subDays(15),
                'views' => 274,
                'is_published' => true,
            ],
            [
                'user_id' => $editorId,
                'type' => Post::TYPE_BERITA,
                'category' => 'Akademik',
                'slug' => 'draf-pengumuman-ujian-praktik-klinik',
                'title' => 'Draf: Jadwal Ujian Praktik Klinik Semester Genap',
                'excerpt' => 'Konten draf yang belum dipublikasikan.',
                'body' => 'Draf internal belum untuk tampil di publik.',
                'image_path' => null,
                'published_at' => null,
                'views' => 0,
                'is_published' => false,
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function trainings(): array
    {
        $today = Carbon::today();
        $date = fn (int $offset): string => $today->copy()->addDays($offset)->toDateString();
        $contact = 'pelatihan@banuasehat.ac.id';

        return [
            [
                'title' => 'Basic Trauma Cardiac Life Support (BTCLS)',
                'slug' => 'plt-2027-01',
                'type' => Training::TYPE_SERTIFIKASI,
                'description' => 'Pelatihan intensif selama 5 hari untuk membekali perawat dan mahasiswa keperawatan tingkat akhir dengan keterampilan penanganan kegawatdaruratan trauma dan henti jantung sesuai standar nasional.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Kampus Banua Sehat',
                'start_date' => $date(18),
                'end_date' => $date(22),
                'registration_deadline' => $date(11),
                'quota' => 30,
                'fee' => 2250000,
                'certificate_name' => 'Sertifikat BTCLS Kemenkes RI (40 JPL)',
                'contact' => $contact,
                'image_path' => 'images/pelatihan_btcls.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Perawatan Luka Modern (Wound Care)',
                'slug' => 'plt-2027-02',
                'type' => Training::TYPE_PELATIHAN,
                'description' => 'Praktik pengkajian luka akut dan kronis, teknik debridement, serta pemilihan balutan modern bersama spesialis.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Lab Mini Hospital',
                'start_date' => $date(31),
                'end_date' => $date(33),
                'registration_deadline' => $date(24),
                'quota' => 20,
                'fee' => 1650000,
                'certificate_name' => 'Sertifikat Pelatihan Perawatan Luka Modern',
                'contact' => $contact,
                'image_path' => 'images/hero_praktik.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Pencegahan & Pengendalian Infeksi (PPI) Dasar',
                'slug' => 'plt-2027-03',
                'type' => Training::TYPE_SERTIFIKASI,
                'description' => 'Pembekalan standar kewaspadaan isolasi, surveilans HAIs, dan keselamatan pasien di rumah sakit dan klinik.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Aula Utama Banua Sehat',
                'start_date' => $date(45),
                'end_date' => $date(47),
                'registration_deadline' => $date(38),
                'quota' => 40,
                'fee' => 1400000,
                'certificate_name' => 'Sertifikat PPI Dasar Kemenkes RI',
                'contact' => $contact,
                'image_path' => 'images/fasilitas_lab.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Keperawatan Intensif (ICU) Dasar',
                'slug' => 'plt-2027-04',
                'type' => Training::TYPE_PELATIHAN,
                'description' => 'Pemantauan hemodinamik, interpretasi EKG dasar, dan manajemen ventilator mekanik bagi perawat ruang intensif.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'RSUD Ulin & Kampus',
                'start_date' => $date(54),
                'end_date' => $date(58),
                'registration_deadline' => $date(46),
                'quota' => 20,
                'fee' => 2800000,
                'certificate_name' => 'Sertifikat Keperawatan Intensif Dasar',
                'contact' => $contact,
                'image_path' => 'images/hero_praktik.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Keperawatan Gawat Darurat Anak',
                'slug' => 'plt-2026-05',
                'type' => Training::TYPE_PELATIHAN,
                'description' => 'Penanganan awal kasus gawat darurat pediatrik meliputi triase, resusitasi, dan komunikasi dengan keluarga pasien.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Lab Mini Hospital',
                'start_date' => $date(-3),
                'end_date' => $date(3),
                'registration_deadline' => $date(-10),
                'quota' => 25,
                'fee' => 1950000,
                'certificate_name' => 'Sertifikat Keperawatan Gawat Darurat Anak',
                'contact' => $contact,
                'image_path' => 'images/berita_wisuda.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Sertifikasi Resusitasi Jantung Paru (RJP) Dasar',
                'slug' => 'plt-2026-06',
                'type' => Training::TYPE_SERTIFIKASI,
                'description' => 'Sertifikasi keterampilan RJP dan penggunaan AED bagi tenaga kesehatan dan pendidik di lingkungan kampus.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Aula Kampus Banua Sehat',
                'start_date' => $date(-45),
                'end_date' => $date(-43),
                'registration_deadline' => $date(-52),
                'quota' => 30,
                'fee' => 950000,
                'certificate_name' => 'Sertifikat RJP Dasar',
                'contact' => $contact,
                'image_path' => 'images/pelatihan_btcls.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Keperawatan Komunitas & Puskesmas',
                'slug' => 'plt-2027-07',
                'type' => Training::TYPE_PELATIHAN,
                'description' => 'Pelatihan draf: asuhan keperawatan komunitas dan kunjungan rumah bersama puskesmas mitra.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Kampus Banua Sehat',
                'start_date' => $date(76),
                'end_date' => $date(78),
                'registration_deadline' => $date(66),
                'quota' => 25,
                'fee' => 1200000,
                'certificate_name' => 'Sertifikat Keperawatan Komunitas',
                'contact' => $contact,
                'image_path' => 'images/hero_kampus.jpg',
                'is_published' => false,
            ],
        ];
    }
}
