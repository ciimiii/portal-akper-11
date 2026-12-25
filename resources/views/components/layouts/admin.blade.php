@props(['title' => 'Panel Admin'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Akper Banua Sehat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-surface-container-low font-body text-light-on-surface antialiased">
    <header class="border-b border-light-outline-variant bg-light-surface">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3 lg:px-8">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-light-primary text-light-on-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">local_hospital</span>
                </span>
                <span class="flex flex-col">
                    <span class="font-title text-title-md text-light-primary leading-tight">Panel Admin</span>
                    <span class="text-body-sm text-light-on-surface-variant">Akper Banua Sehat</span>
                </span>
            </a>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('home') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary">
                    Lihat Situs
                </a>
                <span class="rounded-full bg-light-primary-tint px-3 py-1 font-label text-label-md text-light-on-primary-tint">
                    {{ auth()->user()->isAdmin() ? 'Admin' : 'Editor' }}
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

    <main class="mx-auto max-w-7xl px-4 py-8 lg:px-8">
        {{ $slot }}
    </main>
</body>
</html>
