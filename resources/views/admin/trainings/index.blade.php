<x-layouts.admin title="Kelola Pelatihan">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-label text-label-md uppercase tracking-wide text-light-primary">Konten Editorial</p>
            <h1 class="mt-1 font-headline text-headline-lg text-light-primary">Pelatihan &amp; Sertifikasi</h1>
            <p class="mt-1 text-body-md text-light-on-surface-variant">Kelola jadwal pelatihan dan sertifikasi keperawatan.</p>
        </div>
        <a href="{{ route('admin.trainings.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-light-primary px-5 py-2.5 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Pelatihan
        </a>
    </div>

    <form method="GET" action="{{ route('admin.trainings.index') }}" class="grid gap-3 rounded-lg border border-light-outline-variant bg-light-surface p-4 shadow-card sm:grid-cols-12">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul, slug, lokasi, penyelenggara..."
               class="rounded border border-light-outline-variant px-3.5 py-2 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none sm:col-span-5">
        <select name="jenis" class="rounded border border-light-outline-variant px-3 py-2 text-body-md focus:border-light-primary focus:outline-none sm:col-span-2">
            <option value="">Semua Jenis</option>
            <option value="pelatihan" @selected($type === 'pelatihan')>Pelatihan</option>
            <option value="sertifikasi" @selected($type === 'sertifikasi')>Sertifikasi</option>
        </select>
        <select name="status" class="rounded border border-light-outline-variant px-3 py-2 text-body-md focus:border-light-primary focus:outline-none sm:col-span-3">
            <option value="">Semua Status Waktu</option>
            <option value="akan-datang" @selected($status === 'akan-datang')>Akan Datang</option>
            <option value="berlangsung" @selected($status === 'berlangsung')>Berlangsung</option>
            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
        </select>
        <button type="submit" class="rounded-full bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary hover:bg-light-primary-container sm:col-span-2">
            Filter
        </button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-light-outline-variant bg-light-surface shadow-card">
        <table class="w-full min-w-[760px] text-left text-body-md">
            <thead class="bg-light-surface-container-low font-label text-label-md text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Pelatihan</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Jadwal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tayang</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($trainings as $training)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-label text-label-lg text-light-on-surface">{{ $training->title }}</p>
                            <p class="font-mono text-body-sm text-light-on-surface-variant">{{ $training->slug }} &bull; Kuota {{ $training->quota }} &bull; Rp {{ number_format($training->fee, 0, ',', '.') }}</p>
                        </td>
                        <td class="px-4 py-3 capitalize">{{ $training->type }}</td>
                        <td class="px-4 py-3 text-body-sm text-light-on-surface-variant tabular-nums">
                            {{ $training->start_date->format('d/m/Y') }} – {{ $training->end_date->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-3">
                            <span @class([
                                'rounded-full px-2.5 py-1 font-label text-label-sm capitalize',
                                'bg-light-secondary-container text-light-on-secondary-container' => $training->status === 'akan datang',
                                'bg-warning-container text-on-warning-container' => $training->status === 'berlangsung',
                                'bg-light-surface-container text-light-on-surface-variant' => $training->status === 'selesai',
                            ])>{{ $training->status }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span @class([
                                'rounded-full px-2.5 py-1 font-label text-label-sm',
                                'bg-light-secondary-container text-light-on-secondary-container' => $training->is_published,
                                'bg-light-surface-container text-light-on-surface-variant' => ! $training->is_published,
                            ])>{{ $training->is_published ? 'Publik' : 'Draf' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.trainings.edit', $training) }}" class="rounded-full border border-light-outline-variant px-3 py-1 font-label text-label-sm text-light-primary hover:bg-light-primary-tint">Ubah</a>
                                <form method="POST" action="{{ route('admin.trainings.destroy', $training) }}" onsubmit="return confirm('Hapus pelatihan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-light-error/30 px-3 py-1 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada data pelatihan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $trainings->links() }}
</x-layouts.admin>
