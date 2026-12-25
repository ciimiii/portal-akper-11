<x-layouts.public :site-links="$siteLinks" active="pelatihan">
    <x-slot:title>Pelatihan & Sertifikasi</x-slot:title>

    <section class="bg-light-surface-container-low py-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 lg:px-8">
            <div class="flex flex-col gap-2 border-b border-light-outline-variant pb-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="font-headline text-headline-lg text-light-on-surface">Jadwal Pelatihan &amp; Sertifikasi</h1>
                    <p class="mt-1 font-body text-body-md text-light-on-surface-variant">Temukan program sertifikasi keperawatan terakreditasi untuk peningkatan kompetensi klinis.</p>
                </div>
                <span class="font-label text-label-md text-light-on-surface-variant tabular-nums">Menampilkan {{ $totalCount }} program pelatihan</span>
            </div>

            <section aria-label="Pencarian dan Filter Pelatihan"
                     class="flex flex-col gap-5 rounded-xl border border-light-outline-variant bg-light-surface p-6 shadow-card">
                <form action="{{ route('pelatihan.index') }}" method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                    <label class="flex flex-col gap-1.5 md:col-span-6">
                        <span class="font-label text-label-md text-light-on-surface">Cari Nama atau Kode Pelatihan</span>
                        <span class="relative flex items-center">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 text-[20px] text-light-on-surface-variant" aria-hidden="true">search</span>
                            <input type="search" name="q" value="{{ $query }}" placeholder="Contoh: BTCLS, Wound Care, PPI..."
                                   class="w-full rounded border border-light-outline-variant bg-light-surface py-2.5 pl-11 pr-4 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
                        </span>
                    </label>

                    @if ($activeStatus !== 'semua')
                        <input type="hidden" name="status" value="{{ $activeStatus }}">
                    @endif

                    <label class="flex flex-col gap-1.5 md:col-span-3">
                        <span class="font-label text-label-md text-light-on-surface">Jenis</span>
                        <select name="jenis"
                                class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint">
                            <option value="semua" @selected($activeJenis === 'semua')>Semua Jenis</option>
                            <option value="pelatihan" @selected($activeJenis === 'pelatihan')>Pelatihan</option>
                            <option value="sertifikasi" @selected($activeJenis === 'sertifikasi')>Sertifikasi</option>
                        </select>
                    </label>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-light-primary px-6 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container md:col-span-3">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_list</span>
                        <span>Terapkan</span>
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-2 border-t border-light-outline-variant pt-4">
                    <span class="mr-2 font-label text-label-sm text-light-on-surface-variant">Status:</span>
                    @foreach ([
                        'semua' => 'Semua',
                        'akan-datang' => 'Akan Datang',
                        'berlangsung' => 'Berlangsung',
                        'selesai' => 'Selesai',
                    ] as $key => $label)
                        @php
                            $params = array_filter([
                                'q' => $query,
                                'jenis' => $activeJenis === 'semua' ? null : $activeJenis,
                                'status' => $key === 'semua' ? null : $key,
                            ]);
                        @endphp
                        <a href="{{ route('pelatihan.index', $params) }}"
                           @class([
                               'rounded-full px-4 py-1.5 font-label text-label-sm transition-colors duration-150 ease-state-change',
                               'bg-light-primary text-light-on-primary' => $activeStatus === $key,
                               'border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary' => $activeStatus !== $key,
                           ])>
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </section>

            @if ($trainings->isEmpty())
                <div class="rounded-lg border border-light-outline-variant bg-light-surface p-10 text-center shadow-card">
                    <span class="material-symbols-outlined text-[36px] text-light-primary" aria-hidden="true">event_busy</span>
                    <p class="mt-3 font-title text-title-lg text-light-on-surface">Belum ada pelatihan yang sesuai</p>
                    <p class="mt-1 font-body text-body-md text-light-on-surface-variant">Ubah kata kunci, jenis, atau status untuk melihat jadwal lainnya.</p>
                    <a href="{{ route('pelatihan.index') }}" class="mt-4 inline-flex rounded-full border border-light-outline-variant px-5 py-2 font-label text-label-md text-light-primary hover:bg-light-primary-tint">Reset Filter</a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($trainings as $training)
                        <x-card-pelatihan :training="$training" />
                    @endforeach
                </div>

                <div>{{ $trainings->links() }}</div>
            @endif
        </div>
    </section>
</x-layouts.public>
