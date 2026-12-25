<x-layouts.public :site-links="$siteLinks" active="pelatihan">
    <x-slot:title>{{ $training['title'] }}</x-slot:title>

    <section class="bg-light-surface-container-low py-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 lg:px-8">
            <a href="{{ route('pelatihan.index') }}" class="self-start inline-flex items-center gap-1.5 font-label text-label-md text-light-primary hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Jadwal Pelatihan</span>
            </a>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
                <div class="flex flex-col gap-6 lg:col-span-8">
                    <div class="overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface shadow-card">
                        @if (! empty($training['image_url']))
                            <img src="{{ $training['image_url'] }}" alt="{{ $training['title'] }}" class="h-56 w-full object-cover lg:h-72">
                        @endif
                        <div class="flex flex-col gap-4 p-6 lg:p-8">
                            <div class="flex flex-wrap items-center gap-3">
                                <span @class([
                                    'rounded-full px-3 py-1 font-label text-label-sm',
                                    'bg-light-secondary-container text-light-on-secondary-container' => $training['badge']['style'] === 'success',
                                    'bg-warning-container text-on-warning-container' => $training['badge']['style'] === 'warning',
                                    'bg-light-error-container text-light-on-error-container' => $training['badge']['style'] === 'error',
                                    'bg-light-surface-container text-light-on-surface-variant' => $training['badge']['style'] === 'muted',
                                ])>{{ $training['badge']['label'] }}</span>
                                <span class="font-mono text-mono-md text-light-on-surface-variant">Kode: {{ $training['code'] }}</span>
                                <span class="font-label text-label-sm text-light-primary">{{ $training['type_label'] }}</span>
                            </div>
                            <h1 class="font-headline text-headline-md text-light-on-surface lg:text-headline-lg">{{ $training['title'] }}</h1>
                            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $training['description'] }}</p>
                        </div>
                    </div>

                    @if (! empty($training['highlights']))
                        <section class="flex flex-col gap-4 rounded-xl border border-light-outline-variant bg-light-surface p-6 lg:p-8">
                            <h2 class="font-headline text-headline-md text-light-on-surface">Materi &amp; Praktik Inti</h2>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                @foreach ($training['highlights'] as $highlight)
                                    <div class="flex items-start gap-3 rounded-lg bg-light-surface-container-low p-4">
                                        <span class="material-symbols-outlined mt-0.5 text-[20px] text-light-secondary" aria-hidden="true">check_circle</span>
                                        <div class="flex flex-col gap-1">
                                            <h3 class="font-title text-title-md text-light-on-surface">{{ $highlight['title'] }}</h3>
                                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $highlight['description'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <section class="flex flex-col gap-4 rounded-xl border border-light-outline-variant bg-light-surface p-6 lg:p-8">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Informasi Penyelenggaraan</h2>
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex flex-col gap-1 rounded-lg bg-light-surface-container-low p-4">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Penyelenggara</dt>
                                <dd class="font-title text-title-md text-light-on-surface">{{ $training['organizer'] }}</dd>
                            </div>
                            <div class="flex flex-col gap-1 rounded-lg bg-light-surface-container-low p-4">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Nama Sertifikat</dt>
                                <dd class="font-title text-title-md text-light-on-surface">{{ $training['certificate_name'] ?: '—' }}</dd>
                            </div>
                        </dl>
                    </section>
                </div>

                <aside class="flex flex-col gap-5 rounded-xl border border-light-outline-variant bg-light-surface p-6 shadow-card lg:sticky lg:top-24 lg:col-span-4">
                    <div class="border-b border-light-outline-variant pb-4">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Biaya Pelatihan</span>
                        <p class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $training['fee_formatted'] }}</p>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Termasuk modul, sertifikat, dan konsumsi</span>
                    </div>

                    <div class="flex flex-col gap-3.5 font-body text-body-md">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-light-on-surface-variant">Tanggal</span>
                            <span class="text-right font-label text-label-lg text-light-on-surface tabular-nums">{{ $training['date_range'] }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-light-on-surface-variant">Waktu</span>
                            <span class="font-label text-label-lg text-light-on-surface tabular-nums">08.00 &ndash; 16.00 WITA</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-light-on-surface-variant">Lokasi</span>
                            <span class="text-right font-label text-label-lg text-light-on-surface">{{ $training['location'] }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-light-on-surface-variant">Kuota</span>
                            <span class="font-label text-label-lg text-light-secondary tabular-nums">{{ $training['quota'] }} Peserta</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-light-on-surface-variant">Batas Pendaftaran</span>
                            <span class="font-label text-label-lg text-light-on-surface tabular-nums">{{ $training['deadline_formatted'] }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-light-on-surface-variant">Jenis</span>
                            <span class="font-label text-label-lg text-light-on-surface">{{ $training['type_label'] }}</span>
                        </div>
                    </div>

                    @if (! empty($training['contact']))
                        <a href="mailto:{{ $training['contact'] }}?subject={{ rawurlencode('Informasi Pendaftaran '.$training['title'].' ('.$training['code'].')') }}"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-light-primary px-6 py-3 font-label text-label-lg text-light-on-primary shadow-sm hover:bg-light-primary-container">
                            <span>Hubungi Panitia</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span>
                        </a>
                        <p class="font-body text-body-sm text-light-on-surface-variant text-center">
                            Pendaftaran dan informasi kuota menghubungi panitia melalui {{ $training['contact'] }}.
                        </p>
                    @endif
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
