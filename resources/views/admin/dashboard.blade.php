<x-layouts.admin title="Dashboard">
    <div class="space-y-6">
        <div>
            <p class="font-label text-label-md uppercase tracking-wide text-light-primary">Panel Pengelolaan Konten</p>
            <h1 class="mt-1 font-headline text-headline-lg text-light-primary">
                Selamat datang, {{ auth()->user()->name }}
            </h1>
            <p class="mt-2 text-body-md text-light-on-surface-variant">
                Peran Anda: <strong>{{ auth()->user()->isAdmin() ? 'Admin' : 'Editor' }}</strong>.
                {{ auth()->user()->isAdmin()
                    ? 'Anda memiliki akses ke seluruh modul dan manajemen pengguna.'
                    : 'Anda dapat mengelola berita, pengumuman, dan pelatihan.' }}
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 shadow-[var(--shadow-card)] transition-colors hover:border-light-primary">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-tint text-light-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">group</span>
                    </span>
                    <span>
                        <span class="block font-title text-title-md text-light-primary">Manajemen Pengguna</span>
                        <span class="block text-body-sm text-light-on-surface-variant">Lihat daftar admin &amp; editor</span>
                    </span>
                </a>
            @endif
        </div>
    </div>
</x-layouts.admin>
