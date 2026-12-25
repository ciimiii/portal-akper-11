<x-layouts.public :site-links="$siteLinks" active="fasilitas">
    <x-slot:title>Fasilitas</x-slot:title>

    <section class="border-b border-light-outline-variant bg-light-surface-container-low py-10 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Kampus</span>
            <h1 class="mt-2 font-headline text-headline-lg text-light-on-surface lg:text-display-lg">Fasilitas Penunjang Akademik</h1>
            <p class="mt-3 max-w-3xl font-body text-body-lg text-light-on-surface-variant text-pretty">
                Lingkungan belajar kondusif dengan standar keselamatan, peralatan klinis modern, dan wahana simulasi untuk membekali mahasiswa sebelum praktik di rumah sakit.
            </p>
        </div>
    </section>

    <section class="bg-light-surface py-10 lg:py-section">
        @php
            $featured = collect($facilities)->firstWhere('featured', true);
            $others = collect($facilities)->reject(fn ($item) => ! empty($item['featured']))->values();
        @endphp

        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 lg:px-8">
            @if ($featured)
                <div class="overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface shadow-card lg:grid lg:grid-cols-12">
                    @if (! empty($featured['image_url']))
                        <img src="{{ $featured['image_url'] }}" alt="{{ $featured['name'] }}"
                             class="h-60 w-full object-cover lg:col-span-6 lg:h-[360px]">
                    @endif
                    <div class="flex flex-col justify-center gap-3 p-6 lg:col-span-6 lg:p-10">
                        <span class="self-start rounded-full bg-light-secondary-container px-3 py-1 font-label text-label-sm text-light-on-secondary-container">Fasilitas Utama</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">{{ $featured['name'] }}</h2>
                        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $featured['description'] }}</p>
                    </div>
                </div>
            @endif

            <x-section-heading title="Sarana Belajar & Penunjang Lainnya" size="md" />

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                @foreach ($others as $facility)
                    <div class="flex flex-col gap-3 rounded-lg border border-light-outline-variant bg-light-surface p-6 shadow-card">
                        <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">{{ $facility['icon'] }}</span>
                        <h3 class="font-title text-title-lg text-light-on-surface">{{ $facility['name'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
