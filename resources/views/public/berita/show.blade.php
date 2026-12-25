<x-layouts.public :site-links="$siteLinks" active="berita">
    <x-slot:title>{{ $post['title'] }}</x-slot:title>

    <section class="bg-light-surface-container-low py-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 lg:px-8">
            <a href="{{ route('berita.index') }}" class="self-start inline-flex items-center gap-1.5 font-label text-label-md text-light-primary hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Berita</span>
            </a>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
                <article class="flex flex-col gap-6 rounded-xl border border-light-outline-variant bg-light-surface p-6 shadow-card lg:col-span-8 lg:p-8">
                    <div class="flex flex-col gap-3">
                        <span class="self-start rounded-full bg-light-secondary-container px-3 py-1 font-label text-label-sm text-light-on-secondary-container">{{ $post['category'] }} &bull; {{ $post['date_formatted'] }}</span>
                        <h1 class="font-headline text-headline-md text-light-on-surface text-balance lg:text-headline-lg">{{ $post['title'] }}</h1>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Oleh {{ $post['author'] }} &bull; Dibaca {{ $post['views'] }} kali</p>
                    </div>

                    @if (! empty($post['image_url']))
                        <img src="{{ $post['image_url'] }}" alt="{{ $post['title'] }}" class="h-60 w-full rounded-lg object-cover lg:h-80">
                    @endif

                    <div class="flex max-w-prose flex-col gap-4">
                        @foreach ($post['body'] as $paragraph)
                            <p @class([
                                'font-body text-pretty',
                                'text-body-lg text-light-on-surface' => $loop->first,
                                'text-body-lg text-light-on-surface-variant' => ! $loop->first,
                            ])>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </article>

                <aside class="flex flex-col gap-4 rounded-xl border border-light-outline-variant bg-light-surface p-6 lg:col-span-4">
                    <h2 class="font-title text-title-lg text-light-on-surface">Berita Terkait Lainnya</h2>
                    <div class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($related as $item)
                            <a href="{{ $item['url'] }}" class="group flex flex-col gap-1 py-3">
                                <span class="font-label text-label-sm text-light-secondary">{{ $item['date_short'] }} &bull; {{ $item['category'] }}</span>
                                <span class="font-title text-title-md text-light-on-surface group-hover:text-light-primary">{{ $item['title'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
