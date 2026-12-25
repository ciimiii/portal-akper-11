<x-layouts.public :site-links="$siteLinks" active="program-studi">
    <x-slot:title>Program Studi</x-slot:title>

    <section class="border-b border-light-outline-variant bg-light-surface-container-low py-10 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Akademik</span>
            <h1 class="mt-2 font-headline text-headline-lg text-light-on-surface lg:text-display-lg">Program Studi</h1>
            <p class="mt-3 max-w-3xl font-body text-body-lg text-light-on-surface-variant text-pretty">
                Kurikulum vokasi keperawatan yang memadukan teori keilmuan mutakhir dengan praktik laboratorium dan rumah sakit mitra, serta unit pelatihan berkelanjutan bagi praktisi kesehatan.
            </p>
        </div>
    </section>

    <section class="bg-light-surface py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <x-section-heading title="Program Unggulan"
                               subtitle="Dua jalur pembelajaran untuk calon perawat vokasi dan tenaga kesehatan yang ingin meningkatkan kompetensi klinis." />

            <div class="mt-8 grid grid-cols-1 gap-8 md:grid-cols-2">
                @foreach ($studyPrograms as $program)
                    <div class="flex flex-col justify-between gap-6 rounded-xl border border-light-outline-variant bg-light-surface p-6 shadow-card lg:p-8">
                        <div class="flex flex-col gap-4">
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
                            <h2 class="font-headline text-headline-sm text-light-on-surface">{{ $program['name'] }}</h2>
                            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $program['description'] }}</p>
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

    <section class="bg-light-surface-container-low py-10 lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 lg:px-8">
            <x-section-heading title="Kompetensi & Kurikulum"
                               subtitle="Pembelajaran dirancang melalui integrasi teori, simulasi laboratorium, dan praktik klinis di fasilitas pelayanan kesehatan.">
                <a href="{{ route('pelatihan.index') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-light-primary px-6 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">
                    <span>Lihat Jadwal Pelatihan</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </x-section-heading>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['icon' => 'monitor_heart', 'title' => 'Asuhan Medikal Bedah', 'desc' => 'Pengkajian dan intervensi keperawatan pada pasien dewasa di ruang rawat.'],
                    ['icon' => 'child_care', 'title' => 'Keperawatan Anak & Maternitas', 'desc' => 'Asuhan ibu, bayi, dan anak sesuai tahap perkembangan dan kebutuhan klinis.'],
                    ['icon' => 'medical_services', 'title' => 'Keperawatan Gawat Darurat', 'desc' => 'Triase, resusitasi, dan stabilisasi pasien dengan simulasi IGD modern.'],
                    ['icon' => 'public', 'title' => 'Keperawatan Komunitas', 'desc' => 'Promosi kesehatan, pencegahan penyakit, dan kunjungan rumah bersama puskesmas.'],
                ] as $item)
                    <div class="flex flex-col gap-3 rounded-lg border border-light-outline-variant bg-light-surface p-6 shadow-card">
                        <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">{{ $item['icon'] }}</span>
                        <h3 class="font-title text-title-md text-light-on-surface">{{ $item['title'] }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
