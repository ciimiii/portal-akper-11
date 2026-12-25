<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — Akper Banua Sehat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-surface-container-low font-body text-light-on-surface antialiased">
    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10 lg:px-8">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-md bg-light-primary text-light-on-primary">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">local_hospital</span>
                </span>
                <span class="flex flex-col">
                    <span class="font-title text-title-lg text-light-primary leading-tight">Akper Banua Sehat</span>
                    <span class="text-body-sm text-light-on-surface-variant">Portal Admin</span>
                </span>
            </a>

            <div class="rounded-lg bg-light-surface p-6 shadow-[var(--shadow-card)] lg:p-8">
                <h1 class="font-headline text-headline-md text-light-primary">Masuk ke Panel Admin</h1>
                <p class="mt-2 text-body-md text-light-on-surface-variant">
                    Gunakan akun admin atau editor yang telah terdaftar.
                </p>

                @if ($errors->any())
                    <div role="alert" class="mt-5 rounded-sm border border-light-error bg-light-error-container px-4 py-3 text-body-md text-light-on-error-container">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div role="status" class="mt-5 rounded-sm border border-success bg-success-container px-4 py-3 text-body-md text-on-success-container">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block font-label text-label-lg text-light-on-surface">Email</label>
                        <input id="email" name="email" type="email" autocomplete="username" required
                               value="{{ old('email') }}"
                               class="mt-2 block w-full rounded-sm border border-light-outline-variant bg-light-surface px-3 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20">
                    </div>

                    <div>
                        <label for="password" class="block font-label text-label-lg text-light-on-surface">Kata Sandi</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="mt-2 block w-full rounded-sm border border-light-outline-variant bg-light-surface px-3 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20">
                    </div>

                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-light-primary px-5 py-3 font-label text-label-lg text-light-on-primary transition-colors duration-150 ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span>
                        Masuk
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-body-sm text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="font-label text-label-md text-light-primary hover:underline">
                    &larr; Kembali ke situs publik
                </a>
            </p>
        </div>
    </main>
</body>
</html>
