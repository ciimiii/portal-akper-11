<x-layouts.public :site-links="$siteLinks" active="profil">
    <x-slot:title>Profil</x-slot:title>

    <section class="border-b border-light-outline-variant bg-light-surface-container-low py-10 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Tentang Kami</span>
            <h1 class="mt-2 font-headline text-headline-lg text-light-on-surface lg:text-display-lg">Profil Akademi Keperawatan Banua Sehat</h1>
            <p class="mt-3 max-w-3xl font-body text-body-lg text-light-on-surface-variant text-pretty">
                Akademi Keperawatan Banua Sehat merupakan institusi pendidikan vokasi keperawatan di Kalimantan Selatan yang berkomitmen mencetak tenaga keperawatan profesional, beretika, dan berorientasi pada pelayanan masyarakat.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <span class="rounded-full bg-light-secondary-container px-4 py-1.5 font-label text-label-md text-light-on-secondary-container">Terakreditasi Baik Sekali &bull; LAM-PTKes</span>
                <span class="rounded-full bg-light-primary-tint px-4 py-1.5 font-label text-label-md text-light-on-primary-tint">Pusat Pelatihan &amp; Sertifikasi Klinis</span>
            </div>
        </div>
    </section>

    <section class="bg-light-surface py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-8 rounded-xl border border-light-outline-variant bg-light-surface p-6 shadow-card lg:grid-cols-12 lg:gap-10 lg:p-10">
                <div class="lg:col-span-4">
                    @if (! empty($director['portrait_url']))
                        <img src="{{ $director['portrait_url'] }}" alt="{{ $director['name'] }}"
                             class="h-56 w-full rounded-lg border border-light-outline-variant object-cover lg:h-[340px]">
                    @else
                        <div class="flex h-56 w-full items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container text-light-primary lg:h-[340px]">
                            <span class="material-symbols-outlined text-[48px]" aria-hidden="true">person</span>
                        </div>
                    @endif
                </div>
                <div class="flex flex-col gap-4 lg:col-span-8">
                    <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Sambutan Direktur</span>
                    <h2 class="font-headline text-headline-md text-light-on-surface lg:text-headline-lg">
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

    <section class="bg-light-surface-container-low py-10 lg:py-section">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 lg:grid-cols-12 lg:px-8">
            <div class="flex flex-col gap-4 rounded-xl border border-light-outline-variant bg-light-surface p-6 shadow-card lg:col-span-5 lg:p-8">
                <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-light-primary-tint text-light-primary">
                    <span class="material-symbols-outlined text-[26px]" aria-hidden="true">flag</span>
                </span>
                <h2 class="font-headline text-headline-md text-light-on-surface">Visi</h2>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $director['vision'] }}</p>
            </div>

            <div class="flex flex-col gap-4 rounded-xl border border-light-outline-variant bg-light-surface p-6 shadow-card lg:col-span-7 lg:p-8">
                <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-light-primary-tint text-light-primary">
                    <span class="material-symbols-outlined text-[26px]" aria-hidden="true">task_alt</span>
                </span>
                <h2 class="font-headline text-headline-md text-light-on-surface">Misi</h2>
                <ol class="flex flex-col gap-3">
                    @foreach ($director['mission'] as $mission)
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined mt-0.5 text-[20px] text-light-secondary" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-md text-light-on-surface-variant">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    <section class="bg-light-surface py-10 lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 lg:px-8">
            <x-section-heading title="Identitas & Kontak Kampus"
                               subtitle="Informasi resmi untuk mahasiswa, alumni, mitra rumah sakit, dan masyarakat." />

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div class="flex flex-col gap-2 rounded-lg border border-light-outline-variant bg-light-surface p-6 shadow-card">
                    <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">location_on</span>
                    <h3 class="font-title text-title-md text-light-on-surface">Alamat Kampus</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">Jl. Ahmad Yani Km. 14, Gambut, Banjar, Kalimantan Selatan 70652</p>
                </div>
                <div class="flex flex-col gap-2 rounded-lg border border-light-outline-variant bg-light-surface p-6 shadow-card">
                    <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">call</span>
                    <h3 class="font-title text-title-md text-light-on-surface">Telepon</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant tabular-nums">(0511) 4782-190</p>
                </div>
                <div class="flex flex-col gap-2 rounded-lg border border-light-outline-variant bg-light-surface p-6 shadow-card">
                    <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">mail</span>
                    <h3 class="font-title text-title-md text-light-on-surface">Email Resmi</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">info@banuasehat.ac.id</p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
