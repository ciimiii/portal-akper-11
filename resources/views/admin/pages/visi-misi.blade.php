@php
    $meta = $page->meta ?? [];
    $missionText = implode("\n", $meta['mission'] ?? []);
@endphp

<x-layouts.admin title="Visi & Misi">
    <div>
        <p class="font-label text-label-md uppercase tracking-wide text-light-primary">Admin</p>
        <h1 class="mt-1 font-headline text-headline-lg text-light-primary">Visi &amp; Misi</h1>
        <p class="mt-1 text-body-md text-light-on-surface-variant">Perbarui pernyataan visi dan daftar misi kampus.</p>
    </div>

    <form method="POST" action="{{ route('admin.pages.visi-misi.update') }}"
          class="space-y-6 rounded-lg border border-light-outline-variant bg-light-surface p-6 shadow-card">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <div>
                <label for="title" class="block font-label text-label-md text-light-on-surface">Judul Halaman <span class="text-light-error">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $page->title) }}" required
                       class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
            </div>
            <div>
                <label for="vision" class="block font-label text-label-md text-light-on-surface">Visi <span class="text-light-error">*</span></label>
                <textarea id="vision" name="vision" rows="4" required
                          class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">{{ old('vision', $meta['vision'] ?? $page->content) }}</textarea>
            </div>
            <div>
                <label for="mission_text" class="block font-label text-label-md text-light-on-surface">Misi (satu poin per baris) <span class="text-light-error">*</span></label>
                <textarea id="mission_text" name="mission_text" rows="6" required
                          class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">{{ old('mission_text', $missionText) }}</textarea>
            </div>
            <div>
                <label class="inline-flex items-center gap-2.5 font-label text-label-md text-light-on-surface">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))
                           class="h-4 w-4 rounded border-light-outline-variant text-light-primary">
                    Publikasikan
                </label>
            </div>
        </div>

        <div class="border-t border-light-outline-variant pt-4">
            <button type="submit" class="rounded-full bg-light-primary px-6 py-2.5 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">Simpan Visi &amp; Misi</button>
        </div>
    </form>
</x-layouts.admin>
