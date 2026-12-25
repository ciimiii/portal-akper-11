@php
    $meta = $page->meta ?? [];
    $portraitUrl = \App\Support\MediaUrl::url($meta['portrait_path'] ?? null);
@endphp

<x-layouts.admin title="Sambutan Direktur">
    <div>
        <p class="font-label text-label-md uppercase tracking-wide text-light-primary">Admin</p>
        <h1 class="mt-1 font-headline text-headline-lg text-light-primary">Sambutan Direktur</h1>
        <p class="mt-1 text-body-md text-light-on-surface-variant">Perbarui sambutan, nama, jabatan, dan foto direktur.</p>
    </div>

    <form method="POST" action="{{ route('admin.pages.sambutan.update') }}" enctype="multipart/form-data"
          class="space-y-6 rounded-lg border border-light-outline-variant bg-light-surface p-6 shadow-card">
        @csrf
        @method('PUT')

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="title" class="block font-label text-label-md text-light-on-surface">Judul Bagian <span class="text-light-error">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $page->title) }}" required
                       class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
            </div>
            <div>
                <label for="period" class="block font-label text-label-md text-light-on-surface">Periode Jabatan</label>
                <input type="text" id="period" name="period" value="{{ old('period', $meta['period'] ?? '') }}" placeholder="Periode 2024 – 2028"
                       class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
            </div>
            <div>
                <label for="name" class="block font-label text-label-md text-light-on-surface">Nama Direktur <span class="text-light-error">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $meta['name'] ?? '') }}" required
                       class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
            </div>
            <div>
                <label for="position" class="block font-label text-label-md text-light-on-surface">Jabatan <span class="text-light-error">*</span></label>
                <input type="text" id="position" name="position" value="{{ old('position', $meta['position'] ?? '') }}" required
                       class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
            </div>
            <div class="md:col-span-2">
                <label for="content" class="block font-label text-label-md text-light-on-surface">Isi Sambutan <span class="text-light-error">*</span></label>
                <textarea id="content" name="content" rows="5" required
                          class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">{{ old('content', $page->content) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label for="image" class="block font-label text-label-md text-light-on-surface">Foto Direktur (maks. 2 MB)</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                       class="mt-1.5 block w-full rounded border border-light-outline-variant px-3 py-2 text-body-sm">
                @if ($portraitUrl)
                    <img src="{{ $portraitUrl }}" alt="{{ $meta['name'] ?? 'Direktur' }}" class="mt-3 h-28 w-28 rounded border border-light-outline-variant object-cover">
                @endif
            </div>
            <div class="md:col-span-2">
                <label class="inline-flex items-center gap-2.5 font-label text-label-md text-light-on-surface">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))
                           class="h-4 w-4 rounded border-light-outline-variant text-light-primary">
                    Publikasikan
                </label>
            </div>
        </div>

        <div class="border-t border-light-outline-variant pt-4">
            <button type="submit" class="rounded-full bg-light-primary px-6 py-2.5 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">Simpan Sambutan</button>
        </div>
    </form>
</x-layouts.admin>
