<x-layouts.admin title="Fasilitas">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-label text-label-md uppercase tracking-wide text-light-primary">Admin</p>
            <h1 class="mt-1 font-headline text-headline-lg text-light-primary">Fasilitas</h1>
            <p class="mt-1 text-body-md text-light-on-surface-variant">Kelola daftar fasilitas penunjang akademik kampus.</p>
        </div>
        <a href="{{ route('admin.facilities.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-light-primary px-5 py-2.5 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Fasilitas
        </a>
    </div>

    <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex flex-col gap-3 rounded-lg border border-light-outline-variant bg-light-surface p-4 shadow-card sm:flex-row">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, slug, atau deskripsi..."
               class="flex-1 rounded border border-light-outline-variant px-3.5 py-2 text-body-md focus:border-light-primary focus:outline-none">
        <button type="submit" class="rounded-full bg-light-primary px-5 py-2 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-light-outline-variant bg-light-surface shadow-card">
        <table class="w-full min-w-[680px] text-left text-body-md">
            <thead class="bg-light-surface-container-low font-label text-label-md text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Fasilitas</th>
                    <th class="px-4 py-3">Unggulan</th>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($facilities as $facility)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-label text-label-lg text-light-on-surface">{{ $facility->name }}</p>
                            <p class="font-mono text-body-sm text-light-on-surface-variant">{{ $facility->slug }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $facility->featured ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-4 py-3 tabular-nums">{{ $facility->sort_order }}</td>
                        <td class="px-4 py-3">
                            <span @class([
                                'rounded-full px-2.5 py-1 font-label text-label-sm',
                                'bg-light-secondary-container text-light-on-secondary-container' => $facility->is_published,
                                'bg-light-surface-container text-light-on-surface-variant' => ! $facility->is_published,
                            ])>{{ $facility->is_published ? 'Publik' : 'Draf' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="rounded-full border border-light-outline-variant px-3 py-1 font-label text-label-sm text-light-primary hover:bg-light-primary-tint">Ubah</a>
                                <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-light-error/30 px-3 py-1 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada fasilitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $facilities->links() }}
</x-layouts.admin>
