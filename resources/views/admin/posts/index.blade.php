<x-layouts.admin :title="'Kelola ' . $label">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-label text-label-md uppercase tracking-wide text-light-primary">Konten Editorial</p>
            <h1 class="mt-1 font-headline text-headline-lg text-light-primary">{{ $label }}</h1>
            <p class="mt-1 text-body-md text-light-on-surface-variant">Kelola daftar {{ strtolower($label) }} portal kampus.</p>
        </div>
        <a href="{{ route('admin.posts.create', ['type' => $type]) }}"
           class="inline-flex items-center gap-2 rounded-full bg-light-primary px-5 py-2.5 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah {{ $label }}
        </a>
    </div>

    <form method="GET" action="{{ route('admin.posts.index', ['type' => $type]) }}" class="grid gap-3 rounded-lg border border-light-outline-variant bg-light-surface p-4 shadow-card sm:grid-cols-12">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul, slug, kategori..."
               class="rounded border border-light-outline-variant px-3.5 py-2 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none sm:col-span-7">
        <select name="status" class="rounded border border-light-outline-variant px-3 py-2 text-body-md focus:border-light-primary focus:outline-none sm:col-span-3">
            <option value="">Semua Status</option>
            <option value="publik" @selected($status === 'publik')>Publik</option>
            <option value="draf" @selected($status === 'draf')>Draf</option>
        </select>
        <button type="submit" class="rounded-full bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary hover:bg-light-primary-container sm:col-span-2">
            Cari
        </button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-light-outline-variant bg-light-surface shadow-card">
        <table class="w-full min-w-[700px] text-left text-body-md">
            <thead class="bg-light-surface-container-low font-label text-label-md text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Publikasi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($posts as $post)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-label text-label-lg text-light-on-surface">{{ $post->title }}</p>
                            <p class="font-mono text-body-sm text-light-on-surface-variant">{{ $post->slug }} &bull; {{ $post->author?->name ?? 'Sistem' }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $post->category ?? '—' }}</td>
                        <td class="px-4 py-3 text-body-sm text-light-on-surface-variant tabular-nums">
                            {{ $post->published_at?->format('d/m/Y H:i') ?? '—' }}
                        </td>
                        <td class="px-4 py-3">
                            <span @class([
                                'rounded-full px-2.5 py-1 font-label text-label-sm',
                                'bg-light-secondary-container text-light-on-secondary-container' => $post->is_published,
                                'bg-light-surface-container text-light-on-surface-variant' => ! $post->is_published,
                            ])>{{ $post->is_published ? 'Publik' : 'Draf' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.posts.edit', ['type' => $type, 'post' => $post]) }}" class="rounded-full border border-light-outline-variant px-3 py-1 font-label text-label-sm text-light-primary hover:bg-light-primary-tint">Ubah</a>
                                <form method="POST" action="{{ route('admin.posts.destroy', ['type' => $type, 'post' => $post]) }}" onsubmit="return confirm('Hapus {{ strtolower($label) }} ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-light-error/30 px-3 py-1 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada data {{ strtolower($label) }}.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $posts->links() }}
</x-layouts.admin>
