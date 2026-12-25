<x-layouts.admin title="Testimoni">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-label text-label-md uppercase tracking-wide text-light-primary">Admin</p>
            <h1 class="mt-1 font-headline text-headline-lg text-light-primary">Testimoni</h1>
            <p class="mt-1 text-body-md text-light-on-surface-variant">Kelola kutipan alumni, peserta pelatihan, dan mitra rumah sakit.</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-light-primary px-5 py-2.5 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Testimoni
        </a>
    </div>

    <form method="GET" action="{{ route('admin.testimonials.index') }}" class="flex flex-col gap-3 rounded-lg border border-light-outline-variant bg-light-surface p-4 shadow-card sm:flex-row">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, peran, atau kutipan..."
               class="flex-1 rounded border border-light-outline-variant px-3.5 py-2 text-body-md focus:border-light-primary focus:outline-none">
        <button type="submit" class="rounded-full bg-light-primary px-5 py-2 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-light-outline-variant bg-light-surface shadow-card">
        <table class="w-full min-w-[640px] text-left text-body-md">
            <thead class="bg-light-surface-container-low font-label text-label-md text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Nama &amp; Peran</th>
                    <th class="px-4 py-3">Kutipan</th>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($testimonials as $testimonial)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-label text-label-lg text-light-on-surface">{{ $testimonial->name }}</p>
                            <p class="text-body-sm text-light-on-surface-variant">{{ $testimonial->role }}</p>
                        </td>
                        <td class="px-4 py-3 text-body-sm text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($testimonial->quote, 90) }}</td>
                        <td class="px-4 py-3 tabular-nums">{{ $testimonial->sort_order }}</td>
                        <td class="px-4 py-3">
                            <span @class([
                                'rounded-full px-2.5 py-1 font-label text-label-sm',
                                'bg-light-secondary-container text-light-on-secondary-container' => $testimonial->is_published,
                                'bg-light-surface-container text-light-on-surface-variant' => ! $testimonial->is_published,
                            ])>{{ $testimonial->is_published ? 'Publik' : 'Draf' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="rounded-full border border-light-outline-variant px-3 py-1 font-label text-label-sm text-light-primary hover:bg-light-primary-tint">Ubah</a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Hapus testimoni ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-light-error/30 px-3 py-1 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada testimoni.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $testimonials->links() }}
</x-layouts.admin>
