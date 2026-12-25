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
            <a href="{{ route('admin.trainings.index') }}"
               class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 shadow-[var(--shadow-card)] transition-colors hover:border-light-primary">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-tint text-light-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">event</span>
                </span>
                <span>
                    <span class="block font-title text-title-md text-light-primary">Pelatihan</span>
                    <span class="block text-body-sm text-light-on-surface-variant tabular-nums">{{ $counts['trainings'] }} program</span>
                </span>
            </a>

            <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}"
               class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 shadow-[var(--shadow-card)] transition-colors hover:border-light-primary">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-tint text-light-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">newspaper</span>
                </span>
                <span>
                    <span class="block font-title text-title-md text-light-primary">Berita</span>
                    <span class="block text-body-sm text-light-on-surface-variant tabular-nums">{{ $counts['berita'] }} artikel</span>
                </span>
            </a>

            <a href="{{ route('admin.posts.index', ['type' => 'pengumuman']) }}"
               class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 shadow-[var(--shadow-card)] transition-colors hover:border-light-primary">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-tint text-light-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">campaign</span>
                </span>
                <span>
                    <span class="block font-title text-title-md text-light-primary">Pengumuman</span>
                    <span class="block text-body-sm text-light-on-surface-variant tabular-nums">{{ $counts['pengumuman'] }} item</span>
                </span>
            </a>

            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.hero-slides.index') }}"
                   class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 shadow-[var(--shadow-card)] transition-colors hover:border-light-primary">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-tint text-light-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">slideshow</span>
                    </span>
                    <span>
                        <span class="block font-title text-title-md text-light-primary">Hero Slider</span>
                        <span class="block text-body-sm text-light-on-surface-variant tabular-nums">{{ $counts['hero_slides'] }} slide</span>
                    </span>
                </a>

                <a href="{{ route('admin.study-programs.index') }}"
                   class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 shadow-[var(--shadow-card)] transition-colors hover:border-light-primary">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-tint text-light-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
                    </span>
                    <span>
                        <span class="block font-title text-title-md text-light-primary">Program Studi</span>
                        <span class="block text-body-sm text-light-on-surface-variant tabular-nums">{{ $counts['study_programs'] }} program</span>
                    </span>
                </a>

                <a href="{{ route('admin.facilities.index') }}"
                   class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 shadow-[var(--shadow-card)] transition-colors hover:border-light-primary">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-tint text-light-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">domain</span>
                    </span>
                    <span>
                        <span class="block font-title text-title-md text-light-primary">Fasilitas</span>
                        <span class="block text-body-sm text-light-on-surface-variant tabular-nums">{{ $counts['facilities'] }} fasilitas</span>
                    </span>
                </a>

                <a href="{{ route('admin.testimonials.index') }}"
                   class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 shadow-[var(--shadow-card)] transition-colors hover:border-light-primary">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-tint text-light-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">format_quote</span>
                    </span>
                    <span>
                        <span class="block font-title text-title-md text-light-primary">Testimoni</span>
                        <span class="block text-body-sm text-light-on-surface-variant tabular-nums">{{ $counts['testimonials'] }} testimoni</span>
                    </span>
                </a>

                <a href="{{ route('admin.site-links.index') }}"
                   class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 shadow-[var(--shadow-card)] transition-colors hover:border-light-primary">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-tint text-light-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">link</span>
                    </span>
                    <span>
                        <span class="block font-title text-title-md text-light-primary">Tautan</span>
                        <span class="block text-body-sm text-light-on-surface-variant tabular-nums">{{ $counts['site_links'] }} tautan</span>
                    </span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 shadow-[var(--shadow-card)] transition-colors hover:border-light-primary">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-tint text-light-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">group</span>
                    </span>
                    <span>
                        <span class="block font-title text-title-md text-light-primary">Manajemen Pengguna</span>
                        <span class="block text-body-sm text-light-on-surface-variant tabular-nums">{{ $counts['users'] }} akun</span>
                    </span>
                </a>
            @endif
        </div>
    </div>
</x-layouts.admin>
