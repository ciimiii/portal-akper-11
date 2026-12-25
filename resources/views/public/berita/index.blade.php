<x-layouts.public :site-links="$siteLinks" active="berita">
    <x-slot:title>Berita Kampus</x-slot:title>

    <section class="bg-light-surface-container-low py-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 lg:px-8">
            <div class="border-b border-light-outline-variant pb-6">
                <h1 class="font-headline text-headline-lg text-light-on-surface">Berita &amp; Informasi Kampus</h1>
                <p class="mt-1 font-body text-body-md text-light-on-surface-variant">Liputan resmi kegiatan akademik, wisuda, dan kerja sama layanan kesehatan.</p>
            </div>

            <div class="flex flex-col gap-5 rounded-xl border border-light-outline-variant bg-light-surface p-6 shadow-card">
                <form action="{{ route('berita.index') }}" method="GET" class="flex flex-col gap-4 sm:flex-row sm:items-end">
                    <label class="flex flex-1 flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Cari Berita</span>
                        <span class="relative flex items-center">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 text-[20px] text-light-on-surface-variant" aria-hidden="true">search</span>
                            <input type="search" name="q" value="{{ $query }}" placeholder="Contoh: wisuda, MoU, UKOM..."
                                   class="w-full rounded border border-light-outline-variant bg-light-surface py-2.5 pl-11 pr-4 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
                        </span>
                    </label>
                    @if ($activeKategori !== 'semua')
                        <input type="hidden" name="kategori" value="{{ $activeKategori }}">
                    @endif
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-light-primary px-6 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">
                        Cari
                    </button>
                </form>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-light-outline-variant pt-4">
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ($categories as $category)
                            @php
                                $params = array_filter(['q' => $query, 'kategori' => $category === 'semua' ? null : $category]);
                            @endphp
                            <a href="{{ route('berita.index', $params) }}"
                               @class([
                                   'rounded-full px-4 py-1.5 font-label text-label-md transition-colors duration-150 ease-state-change',
                                   'bg-light-primary text-light-on-primary' => $activeKategori === $category,
                                   'border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary' => $activeKategori !== $category,
                               ])>
                                {{ $category === 'semua' ? 'Semua' : $category }}
                            </a>
                        @endforeach
                    </div>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Menampilkan {{ $posts->total() }} berita</span>
                </div>
            </div>

            @if ($posts->isEmpty())
                <div class="rounded-lg border border-light-outline-variant bg-light-surface p-10 text-center shadow-card">
                    <span class="material-symbols-outlined text-[36px] text-light-primary" aria-hidden="true">search_off</span>
                    <p class="mt-3 font-title text-title-lg text-light-on-surface">Belum ada berita yang sesuai</p>
                    <p class="mt-1 font-body text-body-md text-light-on-surface-variant">Coba gunakan kata kunci atau kategori lain.</p>
                    <a href="{{ route('berita.index') }}" class="mt-4 inline-flex rounded-full border border-light-outline-variant px-5 py-2 font-label text-label-md text-light-primary hover:bg-light-primary-tint">Reset Filter</a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-card-berita :post="$post" />
                    @endforeach
                </div>

                <div>{{ $posts->links() }}</div>
            @endif

            <section class="rounded-xl border border-light-outline-variant bg-light-surface p-6 shadow-card">
                <div class="flex items-center justify-between">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman Resmi</h2>
                    <span class="material-symbols-outlined text-[24px] text-light-primary" aria-hidden="true">campaign</span>
                </div>
                <div class="mt-4 grid grid-cols-1 divide-y divide-light-outline-variant md:grid-cols-3 md:divide-x md:divide-y-0">
                    @foreach ($pengumuman as $item)
                        <a href="{{ $item['url'] }}" class="group flex flex-col gap-1 p-4 first:pl-0 md:last:pr-0">
                            <span class="font-label text-label-sm {{ $loop->first ? 'text-light-primary' : 'text-light-on-surface-variant' }}">{{ $item['date_short'] }}</span>
                            <span class="font-title text-title-md text-light-on-surface group-hover:text-light-primary">{{ $item['title'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $item['excerpt'] }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </section>
</x-layouts.public>
