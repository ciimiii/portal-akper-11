@props(['active' => ''])

@php
    $navItems = [
        ['key' => 'home', 'label' => 'Beranda', 'href' => route('home')],
        ['key' => 'berita', 'label' => 'Berita', 'href' => route('berita.index')],
        ['key' => 'pelatihan', 'label' => 'Pelatihan & Sertifikasi', 'href' => route('pelatihan.index')],
        ['key' => 'program-studi', 'label' => 'Program Studi', 'href' => route('program-studi')],
        ['key' => 'fasilitas', 'label' => 'Fasilitas', 'href' => route('fasilitas')],
    ];
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-3 lg:px-8 lg:py-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary lg:gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-md bg-light-primary text-light-on-primary lg:h-10 lg:w-10">
                <span class="material-symbols-outlined text-[20px] lg:text-[22px]" aria-hidden="true">local_hospital</span>
            </span>
            <span class="flex flex-col">
                <span class="font-title text-title-md text-light-primary leading-tight">Akper Banua Sehat</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">Akademi Keperawatan</span>
            </span>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden items-center gap-7 lg:flex">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}"
                   @class([
                       'font-label text-label-lg transition-colors duration-150 ease-state-change',
                       'text-light-primary border-b-2 border-light-primary pb-1' => $active === $item['key'],
                       'text-light-on-surface-variant hover:text-light-primary' => $active !== $item['key'],
                   ])
                   @if ($active === $item['key']) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
               class="inline-flex items-center justify-center rounded-full bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary shadow-sm transition-colors duration-150 ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                Portal Admin
            </a>
        </div>

        <button type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-nav"
                aria-label="Buka menu navigasi"
                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container-low lg:hidden">
            <span class="material-symbols-outlined text-[22px]" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
        </button>
    </div>

    <nav id="mobile-nav"
         x-cloak
         x-show="open"
         x-transition:enter="transition duration-240 ease-surface-enter"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition duration-150 ease-surface-exit"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         aria-label="Menu Mobile"
         class="border-t border-light-outline-variant bg-light-surface px-4 py-4 flex flex-col gap-3 lg:hidden">
        @foreach ($navItems as $item)
            <a href="{{ $item['href'] }}" @click="open = false"
               @class([
                   'font-label text-label-lg py-1',
                   'text-light-primary' => $active === $item['key'],
                   'text-light-on-surface-variant' => $active !== $item['key'],
               ])>
                {{ $item['label'] }}
            </a>
        @endforeach
        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" @click="open = false"
           class="mt-2 inline-flex items-center justify-center rounded-full bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary">
            Portal Admin
        </a>
    </nav>
</header>
