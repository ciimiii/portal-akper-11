<x-layouts.public :site-links="$siteLinks" active="home">
    <x-slot:title>Beranda</x-slot:title>

    {{-- 1. Hero Slider --}}
    @if (count($slides) > 0)
    <section id="beranda"
             x-data="heroSlider(@js($slides))"
             class="border-b border-light-outline-variant bg-light-surface py-10 lg:py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10">
                <div class="flex flex-col items-start gap-5 lg:col-span-6 lg:gap-6">
                    <span class="inline-flex items-center gap-2 rounded-full bg-light-secondary-container px-4 py-1.5 font-label text-label-sm text-light-on-secondary-container lg:text-label-md">
                        <span class="h-2 w-2 rounded-full bg-light-secondary" aria-hidden="true"></span>
                        Terakreditasi Baik Sekali &bull; LAM-PTKes
                    </span>

                    <h1 x-text="current.title" class="font-headline text-display-lg-mobile text-light-on-surface text-balance lg:text-display-lg">{{ $slides[0]['title'] }}</h1>

                    <p x-text="current.description" class="max-w-prose font-body text-body-md text-light-on-surface-variant text-pretty lg:text-body-lg">{{ $slides[0]['description'] }}</p>

                    <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center">
                        <a href="{{ route('pelatihan.index') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-full bg-light-primary px-6 py-3 font-label text-label-lg text-light-on-primary shadow-sm transition-colors duration-150 ease-state-change hover:bg-light-primary-container">
                            <span>Lihat Jadwal Pelatihan</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a href="{{ route('program-studi') }}"
                           class="inline-flex items-center justify-center rounded-full border border-light-outline-variant bg-light-surface px-6 py-3 font-label text-label-lg text-light-primary transition-colors duration-150 ease-state-change hover:bg-light-primary-tint">
                            Info Penerimaan Mahasiswa
                        </a>
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button type="button" @click="prev()" aria-label="Slide sebelumnya"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container-low">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                        </button>

                        <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide hero">
                            <template x-for="(slide, index) in slides" :key="slide.title">
                                <button type="button"
                                        @click="goTo(index)"
                                        :aria-label="'Slide ' + (index + 1)"
                                        :aria-selected="active === index ? 'true' : 'false'"
                                        :class="active === index ? 'w-8 bg-light-primary' : 'w-2.5 bg-light-outline-variant'"
                                        class="h-2.5 rounded-full transition-all duration-150 ease-state-change"></button>
                            </template>
                        </div>

                        <button type="button" @click="next()" aria-label="Slide berikutnya"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container-low">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative overflow-hidden rounded-lg border border-light-outline-variant bg-light-surface-container-low shadow-hero lg:rounded-xl">
                        <img :src="current.image_url" :alt="current.title"
                             src="{{ $slides[0]['image_url'] }}"
                             alt="{{ $slides[0]['title'] }}"
                             class="h-52 w-full object-cover lg:h-[420px]">
                        <div class="flex items-center justify-between gap-3 border-t border-light-outline-variant bg-light-surface-container-low px-4 py-3 lg:absolute lg:bottom-4 lg:left-4 lg:right-4 lg:rounded-lg lg:border lg:bg-light-surface/95 lg:px-5 lg:py-3.5">
                            <div class="flex flex-col">
                                <span x-text="current.caption_title" class="font-label text-label-md text-light-primary lg:text-label-lg">{{ $slides[0]['caption_title'] }}</span>
                                <span x-text="current.caption_sub" class="font-body text-body-sm text-light-on-surface-variant">{{ $slides[0]['caption_sub'] }}</span>
                            </div>
                            <span x-text="current.caption_badge" class="shrink-0 rounded-full bg-accent-light px-3 py-1 font-label text-label-sm text-on-accent-light">{{ $slides[0]['caption_badge'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- 2. Sambutan Direktur --}}
    <section class="bg-light-surface-container-low py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-6 rounded-lg border border-light-outline-variant bg-light-surface p-5 shadow-card lg:grid-cols-12 lg:gap-10 lg:rounded-xl lg:p-10">
                <div class="flex justify-center lg:col-span-4 lg:justify-start">
                    @if (! empty($director['portrait_url']))
                        <img src="{{ $director['portrait_url'] }}" alt="{{ $director['name'] }}"
                             class="h-24 w-24 rounded-full border border-light-outline-variant object-cover lg:h-[340px] lg:w-full lg:rounded-lg">
                    @else
                        <div class="flex h-24 w-24 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container text-light-primary lg:h-[340px] lg:w-full lg:rounded-lg">
                            <span class="material-symbols-outlined text-[48px]" aria-hidden="true">person</span>
                        </div>
                    @endif
                </div>
                <div class="flex flex-col gap-4 lg:col-span-8">
                    <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Sambutan Direktur</span>
                    <h2 class="font-headline text-headline-sm text-light-on-surface lg:text-headline-lg">
                        Berkomitmen Menghadirkan Pendidikan Keperawatan Unggul dan Beretika
                    </h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty lg:text-body-lg">&ldquo;{{ $director['greeting'] }}&rdquo;</p>
                    <div class="flex flex-col gap-3 border-t border-light-outline-variant pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-title text-title-md text-light-on-surface">{{ $director['name'] }}</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $director['position'] }}</p>
                        </div>
                        <span class="self-start rounded-full bg-light-primary-tint px-4 py-1.5 font-label text-label-md text-light-on-primary-tint sm:self-auto">{{ $director['period'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Berita & Pengumuman --}}
    <section id="berita" class="bg-light-surface py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div class="flex flex-col gap-6 lg:col-span-8">
                    <x-section-heading title="Berita Kampus Terbaru"
                                       subtitle="Informasi kegiatan akademik, pengabdian masyarakat, dan prestasi mahasiswa.">
                        <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline">
                            <span>Semua Berita</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </x-section-heading>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        @foreach ($berita as $post)
                            <x-card-berita :post="$post" compact />
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col gap-6 lg:col-span-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman Resmi</h2>
                        <span class="material-symbols-outlined text-[24px] text-light-primary" aria-hidden="true">campaign</span>
                    </div>
                    <div class="flex flex-1 flex-col justify-between gap-4 rounded-lg border border-light-outline-variant bg-light-surface-container-low p-6">
                        <div class="flex flex-col divide-y divide-light-outline-variant">
                            @foreach ($pengumuman as $item)
                                <article class="flex flex-col gap-1 {{ $loop->first ? 'pb-4' : ($loop->last ? 'pt-4' : 'py-4') }}">
                                    <a href="{{ $item['url'] }}" class="group flex flex-col gap-1">
                                        <div class="flex items-center gap-2">
                                            @if ($loop->first)
                                                <span class="inline-block h-2 w-2 rounded-full bg-accent-light" aria-hidden="true"></span>
                                            @endif
                                            <span @class([
                                                'font-label text-label-sm',
                                                'text-light-primary' => $loop->first,
                                                'text-light-on-surface-variant' => ! $loop->first,
                                            ])>{{ $item['date_short'] }}</span>
                                        </div>
                                        <h3 class="font-title text-title-md text-light-on-surface group-hover:text-light-primary">{{ $item['title'] }}</h3>
                                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $item['excerpt'] }}</p>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Pelatihan Terdekat --}}
    <section id="pelatihan" class="bg-light-surface-container-low py-10 lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 lg:px-8">
            <x-section-heading title="Pelatihan & Sertifikasi Terdekat"
                               subtitle="Tingkatkan kompetensi klinis dengan sertifikat resmi terakreditasi Kemenkes RI.">
                <a href="{{ route('pelatihan.index') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-md text-light-primary transition-colors duration-150 ease-state-change hover:bg-light-primary-tint lg:text-label-lg">
                    <span>Semua Jadwal Pelatihan</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </x-section-heading>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($nearestTrainings as $training)
                    <x-card-pelatihan :training="$training" compact />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Program Studi --}}
    <section id="prodi" class="bg-light-surface py-10 lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 lg:px-8">
            <x-section-heading title="Program Studi Unggulan"
                               subtitle="Kurikulum vokasi keperawatan yang memadukan teori keilmuan mutakhir dengan 60% praktik laboratorium dan rumah sakit." />

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:gap-8">
                @foreach ($studyPrograms as $program)
                    <div class="flex flex-col justify-between gap-4 rounded-xl border border-light-outline-variant bg-light-surface p-6 shadow-card lg:p-8">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-3">
                                <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-light-primary-tint text-light-primary">
                                    <span class="material-symbols-outlined text-[26px]" aria-hidden="true">{{ $program['icon'] }}</span>
                                </span>
                                <span @class([
                                    'rounded-full px-3 py-1 font-label text-label-sm',
                                    'bg-light-secondary-container text-light-on-secondary-container' => $program['badge_style'] === 'success',
                                    'bg-light-primary-tint text-light-on-primary-tint' => $program['badge_style'] === 'tint',
                                ])>{{ $program['badge'] }}</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $program['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $program['description'] }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-light-outline-variant pt-4 font-body text-body-sm text-light-on-surface-variant">
                            @foreach ($program['meta'] as $meta)
                                <span>{{ $meta }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Fasilitas Kampus --}}
    <section id="fasilitas" class="bg-light-surface-container-low py-10 lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 lg:px-8">
            <x-section-heading title="Fasilitas Penunjang Akademik"
                               subtitle="Lingkungan belajar kondusif dengan standar keselamatan dan peralatan klinis modern.">
                <a href="{{ route('fasilitas') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline">
                    <span>Lihat Semua Fasilitas</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </x-section-heading>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                @php
                    $featured = collect($facilities)->firstWhere('featured', true);
                    $others = collect($facilities)->reject(fn ($item) => ! empty($item['featured']))->values();
                @endphp

                @if ($featured)
                    <div class="overflow-hidden rounded-lg border border-light-outline-variant bg-light-surface shadow-card lg:col-span-6">
                        @if (! empty($featured['image_url']))
                            <img src="{{ $featured['image_url'] }}" alt="{{ $featured['name'] }}" class="h-60 w-full object-cover">
                        @endif
                        <div class="flex flex-col gap-2 p-6">
                            <h3 class="font-title text-title-lg text-light-on-surface">{{ $featured['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $featured['description'] }}</p>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:col-span-6">
                    @foreach ($others as $facility)
                        <div class="flex flex-col gap-3 rounded-lg border border-light-outline-variant bg-light-surface p-6">
                            <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">{{ $facility['icon'] }}</span>
                            <h3 class="font-title text-title-md text-light-on-surface">{{ $facility['name'] }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $facility['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 7. Testimoni --}}
    <section class="bg-light-surface py-10 lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 lg:px-8">
            <x-section-heading title="Testimoni Alumni & Mitra Rumah Sakit"
                               subtitle="Pengalaman nyata lulusan dan peserta pelatihan Akper Banua Sehat di dunia kerja." />

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($testimonials as $testimonial)
                    <article class="flex h-full flex-col justify-between gap-4 rounded-lg border border-light-outline-variant bg-light-surface p-6 shadow-card">
                        <div class="flex flex-col gap-3">
                            <span class="material-symbols-outlined text-[28px] text-light-secondary" aria-hidden="true">format_quote</span>
                            <p class="font-body text-body-md text-light-on-surface text-pretty">&ldquo;{{ $testimonial['quote'] }}&rdquo;</p>
                        </div>
                        <div class="border-t border-light-outline-variant pt-3">
                            <p class="font-title text-title-md text-light-on-surface">{{ $testimonial['name'] }}</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $testimonial['role'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
