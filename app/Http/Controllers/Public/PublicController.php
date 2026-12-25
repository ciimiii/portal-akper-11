<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    /**
     * Data contoh digunakan sementara sebelum migration dan konten admin tersedia.
     */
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
            ],
            [
                'title' => 'Pusat Pelatihan & Sertifikasi Klinis Terakreditasi',
                'description' => 'Tingkatkan kompetensi kegawatdaruratan, perawatan luka modern, dan keselamatan pasien melalui pelatihan intensif bersama instruktur praktisi rumah sakit.',
                'image_path' => 'images/hero_praktik.jpg',
                'caption_title' => 'Pelatihan BTCLS Gelombang Januari 2027',
                'caption_sub' => 'Tersedia sertifikat resmi Kemenkes RI (40 JPL)',
                'caption_badge' => 'Info Pelatihan',
            ],
        ];
    }

    private function director(): array
    {
        return [
            'name' => 'Ns. Hj. Siti Rahmawati, S.Kep., M.Kes.',
            'position' => 'Direktur Akademi Keperawatan Banua Sehat',
            'period' => 'Periode 2024 – 2028',
            'portrait_path' => 'images/direktur_portrait.jpg',
            'greeting' => 'Selamat datang di portal resmi Akademi Keperawatan Banua Sehat. Kami terus memperkuat kurikulum berbasis praktik klinis, laboratorium simulasi modern, serta program pelatihan sertifikasi bagi tenaga kesehatan agar lulusan kami siap melayani masyarakat dengan kompetensi tinggi dan ketulusan hati.',
            'vision' => 'Menjadi akademi keperawatan vokasi yang unggul, berakreditasi nasional, dan berkontribusi pada peningkatan mutu layanan kesehatan di Kalimantan Selatan.',
            'mission' => [
                'Menyelenggarakan pendidikan keperawatan vokasi berbasis kompetensi dan praktik klinis yang beretika.',
                'Mengembangkan laboratorium simulasi serta kerja sama wahana praktik dengan rumah sakit mitra.',
                'Menyelenggarakan pelatihan dan sertifikasi keperawatan berstandar nasional bagi mahasiswa, alumni, dan praktisi.',
                'Mendorong pengabdian masyarakat dan riset terapan di bidang keperawatan komunitas.',
            ],
        ];
    }

    private function studyPrograms(): array
    {
        return [
            [
                'name' => 'Diploma III (D3) Keperawatan',
                'icon' => 'school',
                'badge' => 'Akreditasi Baik Sekali',
                'badge_style' => 'success',
                'description' => 'Menyiapkan perawat vokasi terampil dengan penguasaan asuhan keperawatan medikal bedah, anak, maternitas, dan komunitas selama 6 semester.',
                'meta' => ['Durasi: 3 Tahun (112 SKS)', 'Gelar: A.Md.Kep.'],
            ],
            [
                'name' => 'Program Sertifikasi & Pelatihan Klinis',
                'icon' => 'verified',
                'badge' => 'Pusat Pelatihan Resmi',
                'badge_style' => 'tint',
                'description' => 'Unit pelatihan berkelanjutan bagi alumni dan perawat rumah sakit meliputi BTCLS, Wound Care, PPI, dan Keperawatan ICU Dasar.',
                'meta' => ['Sertifikat Resmi Kemenkes', 'Terbuka untuk Umum'],
            ],
        ];
    }

    private function facilities(): array
    {
        return [
            [
                'name' => 'Laboratorium Keperawatan Terpadu (Mini Hospital)',
                'description' => 'Simulasi ruang rawat inap, ruang bersalin, dan IGD dengan manekin interaktif berteknologi tinggi.',
                'image_path' => 'images/fasilitas_lab.jpg',
                'featured' => true,
            ],
            [
                'name' => 'Perpustakaan & E-Journal',
                'description' => 'Lebih dari 6.500 koleksi buku keperawatan dan akses jurnal ilmiah nasional maupun internasional.',
                'icon' => 'menu_book',
            ],
            [
                'name' => 'Lab CBT Uji Kompetensi',
                'description' => '60 unit komputer terstandar untuk latihan Try Out UKOM Nasional dan ujian semester berbasis komputer.',
                'icon' => 'computer',
            ],
            [
                'name' => 'Lab Anatomi & Biomedik',
                'description' => 'Sarana praktikum anatomi, fisiologi, dan mikrobiologi lengkap bagi mahasiswa tingkat awal.',
                'icon' => 'biotech',
            ],
            [
                'name' => 'Asrama & Ruang Mahasiswa',
                'description' => 'Fasilitas asrama terpadu yang aman, nyaman, dan dekat dengan area perkuliahan utama.',
                'icon' => 'groups',
            ],
        ];
    }

    private function testimonials(): array
    {
        return [
            [
                'quote' => 'Pembekalan praktik laboratorium di Akper Banua Sehat sangat membantu saya beradaptasi cepat saat bertugas di ruang IGD.',
                'name' => 'Ns. Ahmad Fauzi, A.Md.Kep.',
                'role' => 'Alumni 2023 • Perawat IGD RSUD Banjarbaru',
            ],
            [
                'quote' => 'Pelatihan BTCLS-nya sangat terstruktur, instruktur ramah dan sabar membimbing simulasi kasus gawat darurat.',
                'name' => 'Dewi Kartika Sari, S.Kep.',
                'role' => 'Peserta Pelatihan BTCLS • Klinik Medika Utama',
            ],
            [
                'quote' => 'Lulusan Banua Sehat memiliki etika komunikasi pasien yang baik dan ketelitian klinis yang sangat dapat diandalkan.',
                'name' => 'dr. Hendra Wijaya, MARS',
                'role' => 'Kepala Bidang Keperawatan • RS Mitra Sehat',
            ],
        ];
    }

    private function posts(): array
    {
        return [
            [
                'type' => 'berita',
                'category' => 'Akademik',
                'slug' => 'wisuda-angkatan-xii-148-perawat-muda-resmi-dilantik',
                'title' => 'Wisuda Angkatan XII: 148 Perawat Muda Resmi Dilantik dan Siap Mengabdi',
                'excerpt' => 'Seluruh lulusan telah lulus Uji Kompetensi Nasional dengan tingkat kelulusan 98,6%.',
                'body' => [
                    'BANJARBARU — Akademi Keperawatan Banua Sehat resmi melantik sebanyak 148 lulusan Program Studi Diploma III Keperawatan Angkatan XII dalam Sidang Senat Terbuka yang berlangsung khidmat di Auditorium Utama Kampus Banua Sehat.',
                    'Direktur Akper Banua Sehat, Ns. Hj. Siti Rahmawati, S.Kep., M.Kes., menyampaikan bahwa seluruh wisudawan tahun ini telah mengikuti Uji Kompetensi Nasional dengan tingkat kelulusan mencapai 98,6 persen, serta telah dibekali sertifikasi kegawatdaruratan BTCLS.',
                    'Sejumlah rumah sakit mitra di Kalimantan Selatan dan Kalimantan Tengah turut hadir melakukan rekrutmen langsung bagi lulusan terbaik guna memperkuat layanan keperawatan di daerah.',
                ],
                'published_at' => '2026-12-20',
                'author' => 'Humas Akper Banua Sehat',
                'views' => 412,
                'image_path' => 'images/berita_wisuda.jpg',
                'is_published' => true,
            ],
            [
                'type' => 'berita',
                'category' => 'Kerja Sama',
                'slug' => 'penandatanganan-mou-praktik-klinik-dengan-rsud-ulin',
                'title' => 'Penandatanganan MoU Praktik Klinik dengan RSUD Ulin',
                'excerpt' => 'Memperluas wahana praktik mahasiswa semester akhir di unit perawatan intensif dan gawat darurat.',
                'body' => [
                    'BANJARBARU — Akademi Keperawatan Banua Sehat dan RSUD Ulin menandatangani perjanjian kerja sama penyelenggaraan praktik klinik bagi mahasiswa semester akhir.',
                    'Kerja sama ini membuka kesempatan pendampingan langsung di unit perawatan intensif, gawat darurat, dan ruang bersalin dengan pembimbing klinis dari tim keperawatan rumah sakit.',
                    'Pihak kampus berharap sinergi ini dapat meningkatkan mutu kompetensi klinis lulusan sekaligus mendukung kebutuhan tenaga keperawatan di wilayah Kalimantan Selatan.',
                ],
                'published_at' => '2026-12-14',
                'author' => 'Humas Akper Banua Sehat',
                'views' => 286,
                'image_path' => 'images/hero_praktik.jpg',
                'is_published' => true,
            ],
            [
                'type' => 'berita',
                'category' => 'Kemahasiswaan',
                'slug' => 'simulasi-tanggap-darurat-bencana-oleh-hmj-keperawatan',
                'title' => 'Simulasi Tanggap Darurat Bencana oleh HMJ Keperawatan',
                'excerpt' => 'Ratusan mahasiswa mengikuti pelatihan pertolongan pertama dan triase lapangan.',
                'body' => [
                    'BANJAR — Himpunan Mahasiswa Jurusan Keperawatan menggelar simulasi tanggap darurat bencana yang melibatkan ratusan mahasiswa dari berbagai angkatan.',
                    'Kegiatan ini mencakup penilaian awal korban, sistem triase lapangan, pertolongan pertama trauma, serta koordinasi evakuasi bersama tim relawan setempat.',
                    'Dosen pembimbing lapangan menilai simulasi tersebut menjadi bekal penting sebelum mahasiswa menjalani praktik klinik di rumah sakit mitra.',
                ],
                'published_at' => '2026-12-05',
                'author' => 'Humas Akper Banua Sehat',
                'views' => 198,
                'image_path' => 'images/pelatihan_btcls.jpg',
                'is_published' => true,
            ],
            [
                'type' => 'berita',
                'category' => 'Akademik',
                'slug' => 'akper-banua-sehat-raih-penghargaan-kampus-vokasi-terbaik',
                'title' => 'Akper Banua Sehat Raih Penghargaan Kampus Vokasi Terbaik',
                'excerpt' => 'Penghargaan diberikan atas kontribusi dalam pendidikan keperawatan berbasis praktik klinis.',
                'body' => [
                    'BANJARBARU — Akademi Keperawatan Banua Sehat menerima penghargaan Kampus Vokasi Terbaik kategori layanan kesehatan dari forum pendidikan vokasi regional.',
                    'Penilaian didasarkan pada tingkat kelulusan uji kompetensi, mutu laboratorium simulasi, serta serapan lulusan di fasilitas pelayanan kesehatan.',
                    'Direktur akademi menyampaikan apresiasi kepada seluruh sivitas akademika dan mitra rumah sakit yang mendukung pembelajaran berbasis kompetensi.',
                ],
                'published_at' => '2026-11-28',
                'author' => 'Humas Akper Banua Sehat',
                'views' => 341,
                'image_path' => 'images/hero_kampus.jpg',
                'is_published' => true,
            ],
            [
                'type' => 'pengumuman',
                'category' => 'Akademik',
                'slug' => 'jadwal-pengisian-krs-semester-genap-2026-2027',
                'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'excerpt' => 'Dibuka mulai 4 Januari hingga 15 Januari 2027 melalui SIAKAD.',
                'body' => [
                    'Pengisian Kartu Rencana Studi (KRS) Semester Genap Tahun Ajaran 2026/2027 dibuka mulai 4 Januari hingga 15 Januari 2027 melalui SIAKAD.',
                    'Mahasiswa wajib berkonsultasi dengan dosen wali sebelum menyetujui KRS dan melengkapi administrasi pembayaran sesuai jadwal yang ditetapkan.',
                ],
                'published_at' => '2026-12-23',
                'author' => 'Bagian Akademik',
                'views' => 520,
                'image_path' => null,
                'is_published' => true,
            ],
            [
                'type' => 'pengumuman',
                'category' => 'Akademik',
                'slug' => 'libur-akademik-hari-raya-natal-dan-tahun-baru',
                'title' => 'Libur Akademik Hari Raya Natal & Tahun Baru',
                'excerpt' => 'Layanan administrasi kembali aktif pada 2 Januari 2027.',
                'body' => [
                    'Aktivitas perkuliahan dan layanan administrasi kampus diliburkan dalam rangka Hari Raya Natal 2026 dan Tahun Baru 2027.',
                    'Layanan administrasi kembali aktif pada 2 Januari 2027, sementara jadwal perkuliahan semester genap dimulai sesuai kalender akademik.',
                ],
                'published_at' => '2026-12-18',
                'author' => 'Bagian Akademik',
                'views' => 389,
                'image_path' => null,
                'is_published' => true,
            ],
            [
                'type' => 'pengumuman',
                'category' => 'Kemahasiswaan',
                'slug' => 'pendaftaran-beasiswa-prestasi-yayasan-banua-sehat',
                'title' => 'Pendaftaran Beasiswa Prestasi Yayasan Banua Sehat',
                'excerpt' => 'Berkas diterima bagian kemahasiswaan paling lambat 20 Januari 2027.',
                'body' => [
                    'Yayasan Banua Sehat membuka pendaftaran Beasiswa Prestasi bagi mahasiswa aktif dengan indeks prestasi kumulatif minimal 3,50.',
                    'Berkas persyaratan dapat diserahkan ke bagian kemahasiswaan paling lambat 20 Januari 2027.',
                ],
                'published_at' => '2026-12-10',
                'author' => 'Bagian Kemahasiswaan',
                'views' => 274,
                'image_path' => null,
                'is_published' => true,
            ],
        ];
    }

    private function trainings(): array
    {
        return [
            [
                'title' => 'Basic Trauma Cardiac Life Support (BTCLS)',
                'slug' => 'plt-2027-01',
                'type' => 'sertifikasi',
                'description' => 'Pelatihan intensif selama 5 hari untuk membekali perawat dan mahasiswa keperawatan tingkat akhir dengan keterampilan penanganan kegawatdaruratan trauma dan henti jantung sesuai standar nasional.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Kampus Banua Sehat',
                'start_date' => '2027-01-12',
                'end_date' => '2027-01-16',
                'registration_deadline' => '2027-01-05',
                'quota' => 30,
                'fee' => 2250000,
                'certificate_name' => 'Sertifikat BTCLS Kemenkes RI (40 JPL)',
                'contact' => 'pelatihan@banuasehat.ac.id',
                'image_path' => 'images/pelatihan_btcls.jpg',
                'is_published' => true,
                'highlights' => [
                    ['title' => 'Initial Assessment & Triase', 'description' => 'Penilaian awal pasien gawat darurat dan sistem triase IGD.'],
                    ['title' => 'Airway & Breathing Management', 'description' => 'Pembebasan jalan napas, intubasi dasar, dan terapi oksigen.'],
                    ['title' => 'Bantuan Hidup Dasar & Lanjut', 'description' => 'Resusitasi jantung paru (RJP) dan penggunaan AED.'],
                    ['title' => 'Stabilisasi & Evakuasi Trauma', 'description' => 'Penanganan syok, pembidaian, dan transportasi pasien trauma.'],
                ],
            ],
            [
                'title' => 'Perawatan Luka Modern (Wound Care)',
                'slug' => 'plt-2027-02',
                'type' => 'pelatihan',
                'description' => 'Praktik pengkajian luka akut dan kronis, teknik debridement, serta pemilihan balutan modern bersama spesialis.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Lab Mini Hospital',
                'start_date' => '2027-01-25',
                'end_date' => '2027-01-27',
                'registration_deadline' => '2027-01-18',
                'quota' => 20,
                'fee' => 1650000,
                'certificate_name' => 'Sertifikat Pelatihan Perawatan Luka Modern',
                'contact' => 'pelatihan@banuasehat.ac.id',
                'image_path' => 'images/hero_praktik.jpg',
                'is_published' => true,
                'highlights' => [
                    ['title' => 'Pengkajian Luka Komprehensif', 'description' => 'Klasifikasi luka akut, kronis, dan penilaian jaringan.'],
                    ['title' => 'Teknik Debridement & Sterilitas', 'description' => 'Prosedur pembersihan luka sesuai standar keselamatan pasien.'],
                    ['title' => 'Pemilihan Balutan Modern', 'description' => 'Penerapan dressing sesuai karakteristik eksudat dan lokasi luka.'],
                    ['title' => 'Praktik Kasus Klinis', 'description' => 'Simulasi perawatan luka pada pasien diabetes dan luka tekan.'],
                ],
            ],
            [
                'title' => 'Pencegahan & Pengendalian Infeksi (PPI) Dasar',
                'slug' => 'plt-2027-03',
                'type' => 'sertifikasi',
                'description' => 'Pembekalan standar kewaspadaan isolasi, surveilans HAIs, dan keselamatan pasien di rumah sakit dan klinik.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Aula Utama Banua Sehat',
                'start_date' => '2027-02-08',
                'end_date' => '2027-02-10',
                'registration_deadline' => '2027-02-01',
                'quota' => 40,
                'fee' => 1400000,
                'certificate_name' => 'Sertifikat PPI Dasar Kemenkes RI',
                'contact' => 'pelatihan@banuasehat.ac.id',
                'image_path' => 'images/fasilitas_lab.jpg',
                'is_published' => true,
                'highlights' => [
                    ['title' => 'Kewaspadaan Standar', 'description' => 'Hand hygiene, alat pelindung diri, dan pengelolaan limbah klinis.'],
                    ['title' => 'Kewaspadaan Berbasis Transmisi', 'description' => 'Isolasi kontak, droplet, dan airborne di fasilitas pelayanan kesehatan.'],
                    ['title' => 'Surveilans HAIs', 'description' => 'Pemantauan infeksi nosokomial dan pelaporan ke tim PPI.'],
                    ['title' => 'Keselamatan Pasien', 'description' => 'Penerapan bundel pencegahan infeksi pada prosedur invasif.'],
                ],
            ],
            [
                'title' => 'Keperawatan Intensif (ICU) Dasar',
                'slug' => 'plt-2027-04',
                'type' => 'pelatihan',
                'description' => 'Pemantauan hemodinamik, interpretasi EKG dasar, dan manajemen ventilator mekanik bagi perawat ruang intensif.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'RSUD Ulin & Kampus',
                'start_date' => '2027-02-17',
                'end_date' => '2027-02-21',
                'registration_deadline' => '2027-02-10',
                'quota' => 20,
                'fee' => 2800000,
                'certificate_name' => 'Sertifikat Keperawatan Intensif Dasar',
                'contact' => 'pelatihan@banuasehat.ac.id',
                'image_path' => 'images/hero_praktik.jpg',
                'is_published' => true,
                'highlights' => [
                    ['title' => 'Pemantauan Hemodinamik', 'description' => 'Interpretasi tanda vital, tekanan darah invasif, dan balance cairan.'],
                    ['title' => 'Interpretasi EKG Dasar', 'description' => 'Pengenalan ritme normal dan aritmia yang memerlukan intervensi.'],
                    ['title' => 'Manajemen Ventilator Mekanik', 'description' => 'Persiapan, pemantauan, dan pencegahan komplikasi ventilasi.'],
                    ['title' => 'Asuhan Pasien Kritis', 'description' => 'Prioritas asuhan keperawatan dan dokumentasi ruang intensif.'],
                ],
            ],
            [
                'title' => 'Keperawatan Gawat Darurat Anak',
                'slug' => 'plt-2026-05',
                'type' => 'pelatihan',
                'description' => 'Penanganan awal kasus gawat darurat pediatrik meliputi triase, resusitasi, dan komunikasi dengan keluarga pasien.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Lab Mini Hospital',
                'start_date' => '2026-12-22',
                'end_date' => '2026-12-28',
                'registration_deadline' => '2026-12-15',
                'quota' => 25,
                'fee' => 1950000,
                'certificate_name' => 'Sertifikat Keperawatan Gawat Darurat Anak',
                'contact' => 'pelatihan@banuasehat.ac.id',
                'image_path' => 'images/berita_wisuda.jpg',
                'is_published' => true,
                'highlights' => [],
            ],
            [
                'title' => 'Sertifikasi Resusitasi Jantung Paru (RJP) Dasar',
                'slug' => 'plt-2026-06',
                'type' => 'sertifikasi',
                'description' => 'Sertifikasi keterampilan RJP dan penggunaan AED bagi tenaga kesehatan dan pendidik di lingkungan kampus.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Aula Kampus Banua Sehat',
                'start_date' => '2026-11-10',
                'end_date' => '2026-11-12',
                'registration_deadline' => '2026-11-03',
                'quota' => 30,
                'fee' => 950000,
                'certificate_name' => 'Sertifikat RJP Dasar',
                'contact' => 'pelatihan@banuasehat.ac.id',
                'image_path' => 'images/pelatihan_btcls.jpg',
                'is_published' => true,
                'highlights' => [],
            ],
            [
                'title' => 'Keperawatan Komunitas & Puskesmas',
                'slug' => 'plt-2027-07',
                'type' => 'pelatihan',
                'description' => 'Pelatihan draf: asuhan keperawatan komunitas dan kunjungan rumah bersama puskesmas mitra.',
                'organizer' => 'Akper Banua Sehat',
                'location' => 'Kampus Banua Sehat',
                'start_date' => '2027-03-10',
                'end_date' => '2027-03-12',
                'registration_deadline' => '2027-03-01',
                'quota' => 25,
                'fee' => 1200000,
                'certificate_name' => 'Sertifikat Keperawatan Komunitas',
                'contact' => 'pelatihan@banuasehat.ac.id',
                'image_path' => 'images/hero_kampus.jpg',
                'is_published' => false,
                'highlights' => [],
            ],
        ];
    }

    private function siteLinks(): array
    {
        return [
            ['label' => 'Sistem Informasi Akademik (SIAKAD)', 'href' => '#'],
            ['label' => 'Perpustakaan Digital', 'href' => '#'],
            ['label' => 'Penerimaan Mahasiswa Baru', 'href' => '#'],
            ['label' => 'Panel Admin Pelatihan', 'href' => '#'],
        ];
    }

    public function home(): View
    {
        $posts = $this->decoratePosts($this->posts());
        $trainings = collect($this->trainings())
            ->filter(fn (array $training): bool => $training['is_published'])
            ->map(fn (array $training): array => $this->decorateTraining($training));

        $nearestTrainings = $trainings
            ->filter(fn (array $training): bool => $training['status'] === 'akan datang')
            ->sortBy('start_date')
            ->take(3)
            ->values()
            ->all();

        return view('public.beranda', [
            'slides' => $this->heroSlides(),
            'director' => $this->director(),
            'berita' => collect($posts)->filter(fn (array $post): bool => $post['type'] === 'berita')->take(2)->values()->all(),
            'pengumuman' => collect($posts)->filter(fn (array $post): bool => $post['type'] === 'pengumuman')->take(3)->values()->all(),
            'nearestTrainings' => $nearestTrainings,
            'studyPrograms' => $this->studyPrograms(),
            'facilities' => $this->facilities(),
            'testimonials' => $this->testimonials(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function profil(): View
    {
        return view('public.profil', [
            'director' => $this->director(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function programStudi(): View
    {
        return view('public.program-studi', [
            'studyPrograms' => $this->studyPrograms(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function fasilitas(): View
    {
        return view('public.fasilitas', [
            'facilities' => $this->facilities(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function berita(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', 'semua');
        $kategori = in_array($kategori, ['semua', 'Akademik', 'Kerja Sama', 'Kemahasiswaan'], true)
            ? $kategori
            : 'semua';

        $items = collect($this->decoratePosts($this->posts()))
            ->filter(fn (array $post): bool => $post['type'] === 'berita' && $post['is_published'])
            ->filter(function (array $post) use ($query, $kategori): bool {
                $matchKategori = $kategori === 'semua' || $post['category'] === $kategori;
                $matchQuery = $query === '' || Str::contains(
                    Str::lower($post['title'].' '.$post['excerpt'].' '.$post['category']),
                    Str::lower($query)
                );

                return $matchKategori && $matchQuery;
            })
            ->sortByDesc('published_at')
            ->values();

        return view('public.berita.index', [
            'posts' => $this->paginate($items, 6),
            'categories' => ['semua', 'Akademik', 'Kerja Sama', 'Kemahasiswaan'],
            'activeKategori' => $kategori,
            'query' => $query,
            'pengumuman' => collect($this->decoratePosts($this->posts()))
                ->filter(fn (array $post): bool => $post['type'] === 'pengumuman' && $post['is_published'])
                ->take(3)
                ->values()
                ->all(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function beritaDetail(string $slug): View
    {
        $posts = $this->decoratePosts($this->posts());
        $post = collect($posts)->first(
            fn (array $item): bool => $item['slug'] === $slug && $item['type'] === 'berita' && $item['is_published']
        );

        abort_if($post === null, 404);

        $related = collect($posts)
            ->filter(fn (array $item): bool => $item['slug'] !== $slug && $item['type'] === 'berita' && $item['is_published'])
            ->take(3)
            ->values()
            ->all();

        return view('public.berita.show', [
            'post' => $post,
            'related' => $related,
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function pelatihan(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $jenis = (string) $request->query('jenis', 'semua');
        $jenis = in_array($jenis, ['semua', 'pelatihan', 'sertifikasi'], true) ? $jenis : 'semua';
        $status = (string) $request->query('status', 'semua');
        $status = in_array($status, ['semua', 'akan-datang', 'berlangsung', 'selesai'], true) ? $status : 'semua';

        $items = collect($this->trainings())
            ->filter(fn (array $training): bool => $training['is_published'])
            ->map(fn (array $training): array => $this->decorateTraining($training))
            ->filter(function (array $training) use ($query, $jenis, $status): bool {
                $matchJenis = $jenis === 'semua' || $training['type'] === $jenis;
                $matchStatus = $status === 'semua' || $training['status_key'] === $status;
                $matchQuery = $query === '' || Str::contains(
                    Str::lower($training['title'].' '.$training['code'].' '.$training['organizer'].' '.$training['location']),
                    Str::lower($query)
                );

                return $matchJenis && $matchStatus && $matchQuery;
            })
            ->sortBy('start_date')
            ->values();

        return view('public.pelatihan.index', [
            'trainings' => $this->paginate($items, 6),
            'totalCount' => $items->count(),
            'activeJenis' => $jenis,
            'activeStatus' => $status,
            'query' => $query,
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function pelatihanDetail(string $slug): View
    {
        $training = collect($this->trainings())->first(
            fn (array $item): bool => $item['slug'] === $slug && $item['is_published']
        );

        abort_if($training === null, 404);

        return view('public.pelatihan.show', [
            'training' => $this->decorateTraining($training),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    private function decoratePosts(array $posts): array
    {
        return array_map(function (array $post): array {
            $date = Carbon::parse($post['published_at'])->locale('id');
            $post['date_formatted'] = $date->translatedFormat('d F Y');
            $post['date_short'] = $date->translatedFormat('d M Y');
            $post['url'] = route('berita.show', $post['slug']);

            return $post;
        }, $posts);
    }

    private function decorateTraining(array $training): array
    {
        $today = Carbon::now('Asia/Makassar')->startOfDay();
        $start = Carbon::parse($training['start_date'])->startOfDay();
        $end = Carbon::parse($training['end_date'])->startOfDay();
        $deadline = Carbon::parse($training['registration_deadline'])->startOfDay();

        $status = match (true) {
            $today->lessThan($start) => 'akan datang',
            $today->lessThanOrEqualTo($end) => 'berlangsung',
            default => 'selesai',
        };

        $statusKey = str_replace(' ', '-', $status);
        $registrationOpen = $status === 'akan datang' && $today->lessThanOrEqualTo($deadline);

        $badge = match (true) {
            $status === 'selesai' => ['label' => 'Selesai', 'style' => 'muted'],
            $status === 'berlangsung' => ['label' => 'Sedang Berlangsung', 'style' => 'success'],
            ! $registrationOpen => ['label' => 'Pendaftaran Ditutup', 'style' => 'error'],
            default => ['label' => 'Pendaftaran Dibuka', 'style' => 'success'],
        };

        $startFormatted = $start->locale('id')->translatedFormat('d F Y');
        $endFormatted = $end->locale('id')->translatedFormat('d F Y');

        $training['status'] = $status;
        $training['status_key'] = $statusKey;
        $training['registration_open'] = $registrationOpen;
        $training['badge'] = $badge;
        $training['code'] = Str::upper($training['slug']);
        $training['type_label'] = $training['type'] === 'sertifikasi' ? 'Sertifikasi' : 'Pelatihan';
        $training['start_date_formatted'] = $startFormatted;
        $training['end_date_formatted'] = $endFormatted;
        $training['date_range'] = $start->isSameDay($end)
            ? $startFormatted
            : $start->translatedFormat('d').' – '.$endFormatted;
        $training['deadline_formatted'] = $deadline->locale('id')->translatedFormat('d F Y');
        $training['fee_formatted'] = 'Rp '.number_format($training['fee'], 0, ',', '.');
        $training['url'] = route('pelatihan.show', $training['slug']);

        return $training;
    }

    private function paginate(Collection $items, int $perPage): LengthAwarePaginator
    {
        $page = max(1, (int) request()->query('page', 1));

        return new LengthAwarePaginator(
            $items->forPage($page, $perPage),
            $items->count(),
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );
    }
}
