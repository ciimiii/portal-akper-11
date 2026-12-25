<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="block font-label text-label-md text-light-on-surface">Nama <span class="text-light-error">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $testimonial->name) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="role" class="block font-label text-label-md text-light-on-surface">Peran / Instansi <span class="text-light-error">*</span></label>
        <input type="text" id="role" name="role" value="{{ old('role', $testimonial->role) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div class="md:col-span-2">
        <label for="quote" class="block font-label text-label-md text-light-on-surface">Kutipan <span class="text-light-error">*</span></label>
        <textarea id="quote" name="quote" rows="4" required
                  class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">{{ old('quote', $testimonial->quote) }}</textarea>
    </div>
    <div>
        <label for="sort_order" class="block font-label text-label-md text-light-on-surface">Urutan Tampil</label>
        <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $testimonial->sort_order) }}"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md tabular-nums focus:border-light-primary focus:outline-none">
    </div>
    <div class="flex items-end pb-2">
        <label class="inline-flex items-center gap-2.5 font-label text-label-md text-light-on-surface">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $testimonial->is_published))
                   class="h-4 w-4 rounded border-light-outline-variant text-light-primary">
            Publikasikan
        </label>
    </div>
</div>
