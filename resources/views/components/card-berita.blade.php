@props(['post', 'compact' => false])

<a href="{{ $post['url'] }}"
   class="group flex h-full flex-col overflow-hidden rounded-lg border border-light-outline-variant bg-light-surface shadow-card transition-colors duration-150 ease-state-change hover:border-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary">
    @if ($post['image_path'])
        <img src="{{ asset($post['image_path']) }}" alt="{{ $post['title'] }}"
             @class([
                 'w-full object-cover',
                 'h-44' => $compact,
                 'h-48' => ! $compact,
             ])>
    @else
        <div @class([
            'flex w-full items-center justify-center bg-light-surface-container text-light-primary',
            'h-44' => $compact,
            'h-48' => ! $compact,
        ])>
            <span class="material-symbols-outlined text-[40px]" aria-hidden="true">campaign</span>
        </div>
    @endif

    <div @class([
        'flex flex-1 flex-col justify-between gap-3',
        'p-5' => $compact,
        'p-6' => ! $compact,
    ])>
        <div class="flex flex-col gap-2">
            <span class="font-label text-label-sm text-light-secondary">{{ $post['date_formatted'] }} &bull; {{ $post['category'] }}</span>
            @if ($compact)
                <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-primary">{{ $post['title'] }}</h3>
                <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">{{ $post['excerpt'] }}</p>
            @else
                <h2 class="font-title text-title-lg text-light-on-surface group-hover:text-light-primary">{{ $post['title'] }}</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $post['excerpt'] }}</p>
            @endif
        </div>

        @unless ($compact)
            <span class="inline-flex items-center gap-1 font-label text-label-md text-light-primary">
                Baca Selengkapnya
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
            </span>
        @endunless
    </div>
</a>
