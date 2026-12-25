@php
    $isEdit = $slide->exists;
    $imageUrl = \App\Support\MediaUrl::url($slide->image_path);
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="block font-label text-label-md text-light-on-surface">Judul Slide <span class="text-light-error">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $slide->title) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>
    <div class="md:col-span-2">
        <label for="description" class="block font-label text-label-md text-light-on-surface">Deskripsi <span class="text-light-error">*</span></label>
        <textarea id="description" name="description" rows="3" required
                  class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">{{ old('description', $slide->description) }}</textarea>
    </div>
    <div>
        <label for="caption_title" class="block font-label text-label-md text-light-on-surface">Judul Keterangan Gambar</label>
        <input type="text" id="caption_title" name="caption_title" value="{{ old('caption_title', $slide->caption_title) }}"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="caption_sub" class="block font-label text-label-md text-light-on-surface">Sub Keterangan</label>
        <input type="text" id="caption_sub" name="caption_sub" value="{{ old('caption_sub', $slide->caption_sub) }}"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="caption_badge" class="block font-label text-label-md text-light-on-surface">Label Badge</label>
        <input type="text" id="caption_badge" name="caption_badge" value="{{ old('caption_badge', $slide->caption_badge) }}"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="sort_order" class="block font-label text-label-md text-light-on-surface">Urutan Tampil</label>
        <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $slide->sort_order) }}"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md tabular-nums focus:border-light-primary focus:outline-none">
    </div>
    <div class="md:col-span-2">
        <label for="image" class="block font-label text-label-md text-light-on-surface">Gambar Slide (maks. 2 MB) @unless($isEdit)<span class="text-light-error">*</span>@endunless</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" {{ $isEdit ? '' : 'required' }}
               class="mt-1.5 block w-full rounded border border-light-outline-variant px-3 py-2 text-body-sm">
        @if ($isEdit && $imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $slide->title }}" class="mt-3 h-28 w-48 rounded border border-light-outline-variant object-cover">
        @endif
    </div>
    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2.5 font-label text-label-md text-light-on-surface">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $slide->is_published))
                   class="h-4 w-4 rounded border-light-outline-variant text-light-primary">
            Publikasikan
        </label>
    </div>
</div>
