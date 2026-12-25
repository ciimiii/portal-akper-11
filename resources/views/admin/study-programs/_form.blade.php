<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="name" class="block font-label text-label-md text-light-on-surface">Nama Program Studi <span class="text-light-error">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $program->name) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="slug" class="block font-label text-label-md text-light-on-surface">Slug</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $program->slug) }}" placeholder="Otomatis dari nama jika dikosongkan"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 font-mono text-mono-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="icon" class="block font-label text-label-md text-light-on-surface">Ikon (Material Symbols)</label>
        <input type="text" id="icon" name="icon" value="{{ old('icon', $program->icon) }}" placeholder="school, verified..."
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="badge" class="block font-label text-label-md text-light-on-surface">Label Badge</label>
        <input type="text" id="badge" name="badge" value="{{ old('badge', $program->badge) }}"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="badge_style" class="block font-label text-label-md text-light-on-surface">Gaya Badge</label>
        <select id="badge_style" name="badge_style" class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
            <option value="success" @selected(old('badge_style', $program->badge_style) === 'success')>Hijau (Success)</option>
            <option value="tint" @selected(old('badge_style', $program->badge_style) === 'tint')>Teal lembut (Tint)</option>
        </select>
    </div>
    <div class="md:col-span-2">
        <label for="description" class="block font-label text-label-md text-light-on-surface">Deskripsi <span class="text-light-error">*</span></label>
        <textarea id="description" name="description" rows="4" required
                  class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">{{ old('description', $program->description) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label for="meta_text" class="block font-label text-label-md text-light-on-surface">Informasi Tambahan (satu per baris)</label>
        <textarea id="meta_text" name="meta_text" rows="3" placeholder="Durasi: 3 Tahun (112 SKS)&#10;Gelar: A.Md.Kep."
                  class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">{{ old('meta_text', implode("\n", $program->meta ?? [])) }}</textarea>
    </div>
    <div>
        <label for="sort_order" class="block font-label text-label-md text-light-on-surface">Urutan Tampil</label>
        <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $program->sort_order) }}"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md tabular-nums focus:border-light-primary focus:outline-none">
    </div>
    <div class="flex items-end pb-2">
        <label class="inline-flex items-center gap-2.5 font-label text-label-md text-light-on-surface">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $program->is_published))
                   class="h-4 w-4 rounded border-light-outline-variant text-light-primary">
            Publikasikan
        </label>
    </div>
</div>
