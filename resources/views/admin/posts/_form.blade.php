@php
    $isEdit = $post->exists;
    $imageUrl = \App\Support\MediaUrl::url($post->image_path);
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="block font-label text-label-md text-light-on-surface">Judul {{ $label }} <span class="text-light-error">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div>
        <label for="slug" class="block font-label text-label-md text-light-on-surface">Slug</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="Otomatis dari judul jika dikosongkan"
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div>
        <label for="category" class="block font-label text-label-md text-light-on-surface">Kategori</label>
        <input type="text" id="category" name="category" value="{{ old('category', $post->category) }}" placeholder="Akademik, Kerja Sama, Kemahasiswaan..."
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div>
        <label for="published_at" class="block font-label text-label-md text-light-on-surface">Tanggal Publikasi</label>
        <input type="datetime-local" id="published_at" name="published_at"
               value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div class="flex items-end pb-2">
        <label class="inline-flex items-center gap-2.5 font-label text-label-md text-light-on-surface">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))
                   class="h-4 w-4 rounded border-light-outline-variant text-light-primary">
            Publikasikan (tampil di halaman publik)
        </label>
    </div>

    <div class="md:col-span-2">
        <label for="excerpt" class="block font-label text-label-md text-light-on-surface">Ringkasan</label>
        <textarea id="excerpt" name="excerpt" rows="2"
                  class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">{{ old('excerpt', $post->excerpt) }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label for="body" class="block font-label text-label-md text-light-on-surface">Isi {{ $label }} <span class="text-light-error">*</span></label>
        <textarea id="body" name="body" rows="8" required
                  class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">{{ old('body', $post->body) }}</textarea>
        <p class="mt-1 text-body-sm text-light-on-surface-variant">Pisahkan antar paragraf dengan baris kosong.</p>
    </div>

    <div class="md:col-span-2">
        <label for="image" class="block font-label text-label-md text-light-on-surface">Gambar (maks. 2 MB)</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
               class="mt-1.5 block w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-sm">
        @if ($isEdit && $imageUrl)
            <div class="mt-3 flex flex-wrap items-center gap-4">
                <img src="{{ $imageUrl }}" alt="{{ $post->title }}" class="h-24 w-36 rounded border border-light-outline-variant object-cover">
                <label class="inline-flex items-center gap-2 text-body-sm text-light-on-surface-variant">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-light-outline-variant">
                    Hapus gambar saat ini
                </label>
            </div>
        @endif
    </div>
</div>
