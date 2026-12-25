@props(['training', 'compact' => false])

@php
    $badgeClasses = match ($training['badge']['style']) {
        'success' => 'bg-light-secondary-container text-light-on-secondary-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'error' => 'bg-light-error-container text-light-on-error-container',
        default => 'bg-light-surface-container text-light-on-surface-variant',
    };
@endphp

<article class="flex h-full flex-col justify-between gap-4 rounded-lg border border-light-outline-variant bg-light-surface p-6 shadow-card">
    <div class="flex flex-col gap-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="rounded-full px-3 py-1 font-label text-label-sm {{ $badgeClasses }}">{{ $training['badge']['label'] }}</span>
            <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $training['code'] }}</span>
        </div>

        <header class="flex flex-col gap-1">
            @if ($compact)
                <h3 class="font-title text-title-lg text-light-on-surface">{{ $training['title'] }}</h3>
            @else
                <h2 class="font-title text-title-lg text-light-on-surface">{{ $training['title'] }}</h2>
            @endif
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $training['description'] }}</p>
        </header>

        @if ($compact)
            <dl class="grid grid-cols-1 gap-2 rounded-lg bg-light-surface-container-low p-3.5 text-body-sm">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">calendar_today</span>
                    <dt class="sr-only">Tanggal</dt>
                    <dd class="font-body text-body-sm text-light-on-surface">{{ $training['date_range'] }}</dd>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">location_on</span>
                    <dt class="sr-only">Lokasi</dt>
                    <dd class="font-body text-body-sm text-light-on-surface">{{ $training['location'] }}</dd>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">group</span>
                    <dt class="sr-only">Kuota</dt>
                    <dd class="font-body text-body-sm text-light-on-surface tabular-nums">Kuota: {{ $training['quota'] }} Peserta</dd>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">verified</span>
                    <dt class="sr-only">Jenis</dt>
                    <dd class="font-body text-body-sm text-light-on-surface">Jenis: {{ $training['type_label'] }}</dd>
                </div>
            </dl>
        @else
            <div class="grid grid-cols-1 gap-2 pt-2 text-body-sm text-light-on-surface-variant sm:grid-cols-2">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">calendar_today</span>
                    <span>{{ $training['date_range'] }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">location_on</span>
                    <span>{{ $training['location'] }}</span>
                </div>
            </div>
        @endif
    </div>

    <footer class="flex items-center justify-between gap-3 pt-4 border-t border-light-outline-variant">
        @if ($compact)
            <span class="font-label text-label-lg text-light-primary tabular-nums">{{ $training['fee_formatted'] }}</span>
            <a href="{{ $training['url'] }}"
               class="inline-flex items-center justify-center rounded-full bg-light-primary px-5 py-2 font-label text-label-md text-light-on-primary transition-colors duration-150 ease-state-change hover:bg-light-primary-container">
                Lihat Detail
            </a>
        @else
            <div>
                <span class="block font-body text-body-sm text-light-on-surface-variant">Biaya Investasi</span>
                <span class="font-label text-label-lg text-light-primary tabular-nums">{{ $training['fee_formatted'] }}</span>
            </div>
            <a href="{{ $training['url'] }}"
               class="inline-flex items-center justify-center rounded-full bg-light-primary px-5 py-2.5 font-label text-label-md text-light-on-primary transition-colors duration-150 ease-state-change hover:bg-light-primary-container">
                Lihat Detail
            </a>
        @endif
    </footer>
</article>
