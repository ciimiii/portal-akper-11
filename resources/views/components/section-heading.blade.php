@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
    'size' => 'lg',
])

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="flex max-w-2xl flex-col gap-1.5">
        @if ($eyebrow)
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">{{ $eyebrow }}</span>
        @endif
        <h2 @class([
            'font-headline text-light-on-surface',
            'text-headline-lg' => $size === 'lg',
            'text-headline-md' => $size === 'md',
            'text-headline-sm' => $size === 'sm',
        ])>{{ $title }}</h2>
        @if ($subtitle)
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $subtitle }}</p>
        @endif
    </div>

    @if (trim($slot) !== '')
        <div class="shrink-0">{{ $slot }}</div>
    @endif
</div>
