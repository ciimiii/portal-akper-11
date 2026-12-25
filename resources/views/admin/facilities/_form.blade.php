@php
    $isEdit = $facility->exists;
    $imageUrl = \App\Support\MediaUrl::url($facility->image_path);
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="name" class="block font-label text-label-md text-light-on-surface">Nama Fasilitas <span class="text-light-error">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $facility->name) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="slug" class="block font-label text-label-md text-light-on-surface">Slug</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $facility->slug) }}" placeholder="Otomatis dari nama jika dikosongkan"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 font-mono text-mono-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="icon" class="block font-label text-label-md text-light-on-surface">Ikon (Material Symbols)</label>
        <input type="text" id="icon" name="icon" value="{{ old('icon', $facility->icon) }}" placeholder="menu_book, computer, biotech..."
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div class="md:col-span-2">
        <label for="description" class="block font-label text-label-md text-light-on-surface">Deskripsi <span class="text-light-error">*</span></label>
        <textarea id="description" name="description" rows="4" required
                  class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">{{ old('description', $facility->description) }}</textarea>
    </div>
    <div>
        <label for="sort_order" class="block font-label text-label-md text-light-on-surface">Urutan Tampil</label>
        <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $facility->sort_order) }}"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md tabular-nums focus:border-light-primary focus:outline-none">
    </div>
    <div class="flex flex-col justify-end gap-2 pb-1">
        <label class="inline-flex items-center gap-2.5 font-label text-label-md text-light-on-surface">
            <input type="checkbox" name="featured" value="1" @checked(old('featured', $facility->featured))
                   class="h-4 w-4 rounded border-light-outline-variant text-light-primary">
            Tampilkan sebagai fasilitas utama
        </label>
        <label class="inline-flex items-center gap-2.5 font-label text-label-md text-light-on-surface">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $facility->is_published))
                   class="h-4 w-4 rounded border-light-outline-variant text-light-primary">
            Publikasikan
        </label>
    </div>
    <div class="md:col-span-2">
        <label for="image" class="block font-label text-label-md text-light-on-surface">Gambar (maks. 2 MB)</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
               class="mt-1.5 block w-full rounded border border-light-outline-variant px-3 py-2 text-body-sm">
        @if ($isEdit && $imageUrl)
            <div class="mt-3 flex flex-wrap items-center gap-4">
                <img src="{{ $imageUrl }}" alt="{{ $facility->name }}" class="h-24 w-36 rounded border border-light-outline-variant object-cover">
                <label class="inline-flex items-center gap-2 text-body-sm text-light-on-surface-variant">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-light-outline-variant">
                    Hapus gambar saat ini
                </label>
            </div>
        @endif
    </div>
</div>
