@props(['title' => 'Panel Admin'])

@php
    $user = auth()->user();
    $editorialLinks = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Pelatihan', 'route' => 'admin.trainings.index', 'active' => 'admin.trainings.*', 'icon' => 'event'],
        ['label' => 'Berita', 'route' => 'admin.posts.index', 'params' => ['type' => 'berita'], 'active' => null, 'icon' => 'newspaper'],
        ['label' => 'Pengumuman', 'route' => 'admin.posts.index', 'params' => ['type' => 'pengumuman'], 'active' => null, 'icon' => 'campaign'],
    ];

    $adminLinks = [
        ['label' => 'Hero Slider', 'route' => 'admin.hero-slides.index', 'active' => 'admin.hero-slides.*', 'icon' => 'slideshow'],
        ['label' => 'Sambutan', 'route' => 'admin.pages.sambutan.edit', 'active' => 'admin.pages.sambutan.*', 'icon' => 'record_voice_over'],
        ['label' => 'Visi & Misi', 'route' => 'admin.pages.visi-misi.edit', 'active' => 'admin.pages.visi-misi.*', 'icon' => 'flag'],
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'active' => 'admin.study-programs.*', 'icon' => 'school'],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'active' => 'admin.facilities.*', 'icon' => 'domain'],
        ['label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'active' => 'admin.testimonials.*', 'icon' => 'format_quote'],
        ['label' => 'Tautan', 'route' => 'admin.site-links.index', 'active' => 'admin.site-links.*', 'icon' => 'link'],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'group'],
    ];

    $isNavActive = function (array $item): bool {
        if ($item['active'] !== null) {
            return request()->routeIs($item['active']);
        }
        if ($item['route'] === 'admin.posts.index' && isset($item['params']['type'])) {
            return request()->routeIs('admin.posts.*') && request()->route('type') === $item['params']['type'];
        }
        return false;
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Akper Banua Sehat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-surface-container-low font-body text-light-on-surface antialiased" x-data="{ navOpen: false }">
    <header class="sticky top-0 z-30 border-b border-light-outline-variant bg-light-surface">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3 lg:px-8">
            <div class="flex items-center gap-3">
                <button type="button"
                        @click="navOpen = !navOpen"
                        aria-label="Buka menu admin"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low lg:hidden">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                </button>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-light-primary text-light-on-primary">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">local_hospital</span>
                    </span>
                    <span class="flex flex-col">
                        <span class="font-title text-title-md text-light-primary leading-tight">Panel Admin</span>
                        <span class="text-body-sm text-light-on-surface-variant">Akper Banua Sehat</span>
                    </span>
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('home') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary">
                    Lihat Situs
                </a>
                <span class="rounded-full bg-light-primary-tint px-3 py-1 font-label text-label-md text-light-on-primary-tint">
                    {{ $user->isAdmin() ? 'Admin' : 'Editor' }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant px-3 py-1.5 font-label text-label-md text-light-on-surface hover:bg-light-surface-container-low">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 lg:flex-row lg:px-8 lg:py-8">
        <aside class="lg:w-60 lg:shrink-0" :class="navOpen ? 'block' : 'hidden lg:block'">
            <nav aria-label="Menu Admin" class="space-y-4 rounded-lg border border-light-outline-variant bg-light-surface p-3 shadow-card lg:sticky lg:top-20">
                <div>
                    <p class="px-3 pb-1.5 font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">Konten Utama</p>
                    <ul class="space-y-0.5">
                        @foreach ($editorialLinks as $item)
                            @php
                                $active = $isNavActive($item);
                                $url = Route::has($item['route']) ? route($item['route'], $item['params'] ?? []) : '#';
                            @endphp
                            <li>
                                <a href="{{ $url }}"
                                   @class([
                                       'flex items-center gap-2.5 rounded-md px-3 py-2 font-label text-label-md transition-colors',
                                       'bg-light-primary text-light-on-primary' => $active,
                                       'text-light-on-surface-variant hover:bg-light-primary-tint hover:text-light-primary' => ! $active,
                                   ])>
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $item['icon'] }}</span>
                                    <span>{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if ($user->isAdmin())
                    <div class="border-t border-light-outline-variant pt-3">
                        <p class="px-3 pb-1.5 font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">Pengaturan Admin</p>
                        <ul class="space-y-0.5">
                            @foreach ($adminLinks as $item)
                                @php
                                    $active = $isNavActive($item);
                                    $url = Route::has($item['route']) ? route($item['route'], $item['params'] ?? []) : '#';
                                @endphp
                                <li>
                                    <a href="{{ $url }}"
                                       @class([
                                           'flex items-center gap-2.5 rounded-md px-3 py-2 font-label text-label-md transition-colors',
                                           'bg-light-primary text-light-on-primary' => $active,
                                           'text-light-on-surface-variant hover:bg-light-primary-tint hover:text-light-primary' => ! $active,
                                       ])>
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $item['icon'] }}</span>
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </nav>
        </aside>

        <main class="min-w-0 flex-1 space-y-6">
            @if (session('success'))
                <div role="status" class="flex items-start gap-3 rounded-md border border-light-secondary/30 bg-light-secondary-container px-4 py-3 text-body-md text-light-on-secondary-container">
                    <span class="material-symbols-outlined mt-0.5 text-[20px]" aria-hidden="true">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="flex items-start gap-3 rounded-md border border-light-error/30 bg-light-error-container px-4 py-3 text-body-md text-light-on-error-container">
                    <span class="material-symbols-outlined mt-0.5 text-[20px]" aria-hidden="true">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-md border border-light-error/30 bg-light-error-container px-4 py-3 text-body-md text-light-on-error-container">
                    <p class="font-label text-label-md">Periksa kembali isian formulir:</p>
                    <ul class="mt-1 list-disc pl-5 text-body-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
