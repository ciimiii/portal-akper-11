<x-layouts.admin title="Tautan Sistem Informasi">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-label text-label-md uppercase tracking-wide text-light-primary">Admin</p>
            <h1 class="mt-1 font-headline text-headline-lg text-light-primary">Tautan Sistem Informasi</h1>
            <p class="mt-1 text-body-md text-light-on-surface-variant">Kelola daftar tautan layanan akademik pada footer situs.</p>
        </div>
        <a href="{{ route('admin.site-links.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-light-primary px-5 py-2.5 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Tautan
        </a>
    </div>

    <form method="GET" action="{{ route('admin.site-links.index') }}" class="flex flex-col gap-3 rounded-lg border border-light-outline-variant bg-light-surface p-4 shadow-card sm:flex-row">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari label atau URL tautan..."
               class="flex-1 rounded border border-light-outline-variant px-3.5 py-2 text-body-md focus:border-light-primary focus:outline-none">
        <button type="submit" class="rounded-full bg-light-primary px-5 py-2 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-light-outline-variant bg-light-surface shadow-card">
        <table class="w-full min-w-[600px] text-left text-body-md">
            <thead class="bg-light-surface-container-low font-label text-label-md text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Label</th>
                    <th class="px-4 py-3">URL</th>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($links as $link)
                    <tr>
                        <td class="px-4 py-3 font-label text-label-lg text-light-on-surface">{{ $link->label }}</td>
                        <td class="px-4 py-3 font-mono text-body-sm text-light-on-surface-variant">{{ $link->href }}</td>
                        <td class="px-4 py-3 tabular-nums">{{ $link->sort_order }}</td>
                        <td class="px-4 py-3">
                            <span @class([
                                'rounded-full px-2.5 py-1 font-label text-label-sm',
                                'bg-light-secondary-container text-light-on-secondary-container' => $link->is_published,
                                'bg-light-surface-container text-light-on-surface-variant' => ! $link->is_published,
                            ])>{{ $link->is_published ? 'Publik' : 'Draf' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.site-links.edit', $link) }}" class="rounded-full border border-light-outline-variant px-3 py-1 font-label text-label-sm text-light-primary hover:bg-light-primary-tint">Ubah</a>
                                <form method="POST" action="{{ route('admin.site-links.destroy', $link) }}" onsubmit="return confirm('Hapus tautan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-light-error/30 px-3 py-1 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada tautan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $links->links() }}
</x-layouts.admin>
