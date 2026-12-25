@php
    $isEdit = $training->exists;
    $imageUrl = \App\Support\MediaUrl::url($training->image_path);
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="block font-label text-label-md text-light-on-surface">Judul Pelatihan <span class="text-light-error">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $training->title) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div>
        <label for="slug" class="block font-label text-label-md text-light-on-surface">Slug / Kode Unik</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $training->slug) }}" placeholder="Otomatis dari judul jika dikosongkan"
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div>
        <label for="type" class="block font-label text-label-md text-light-on-surface">Jenis <span class="text-light-error">*</span></label>
        <select id="type" name="type" required
                class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
            <option value="pelatihan" @selected(old('type', $training->type) === 'pelatihan')>Pelatihan</option>
            <option value="sertifikasi" @selected(old('type', $training->type) === 'sertifikasi')>Sertifikasi</option>
        </select>
    </div>

    <div>
        <label for="organizer" class="block font-label text-label-md text-light-on-surface">Penyelenggara <span class="text-light-error">*</span></label>
        <input type="text" id="organizer" name="organizer" value="{{ old('organizer', $training->organizer) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div>
        <label for="location" class="block font-label text-label-md text-light-on-surface">Lokasi <span class="text-light-error">*</span></label>
        <input type="text" id="location" name="location" value="{{ old('location', $training->location) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div>
        <label for="start_date" class="block font-label text-label-md text-light-on-surface">Tanggal Mulai <span class="text-light-error">*</span></label>
        <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $training->start_date?->format('Y-m-d')) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div>
        <label for="end_date" class="block font-label text-label-md text-light-on-surface">Tanggal Selesai <span class="text-light-error">*</span></label>
        <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $training->end_date?->format('Y-m-d')) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div>
        <label for="registration_deadline" class="block font-label text-label-md text-light-on-surface">Batas Pendaftaran <span class="text-light-error">*</span></label>
        <input type="date" id="registration_deadline" name="registration_deadline" value="{{ old('registration_deadline', $training->registration_deadline?->format('Y-m-d')) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
        <p class="mt-1 text-body-sm text-light-on-surface-variant">Tidak boleh setelah tanggal mulai.</p>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="quota" class="block font-label text-label-md text-light-on-surface">Kuota <span class="text-light-error">*</span></label>
            <input type="number" id="quota" name="quota" min="1" value="{{ old('quota', $training->quota) }}" required
                   class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
        </div>
        <div>
            <label for="fee" class="block font-label text-label-md text-light-on-surface">Biaya (Rp) <span class="text-light-error">*</span></label>
            <input type="number" id="fee" name="fee" min="0" value="{{ old('fee', $training->fee) }}" required
                   class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
        </div>
    </div>

    <div>
        <label for="certificate_name" class="block font-label text-label-md text-light-on-surface">Nama Sertifikat</label>
        <input type="text" id="certificate_name" name="certificate_name" value="{{ old('certificate_name', $training->certificate_name) }}"
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div>
        <label for="contact" class="block font-label text-label-md text-light-on-surface">Kontak Panitia</label>
        <input type="text" id="contact" name="contact" value="{{ old('contact', $training->contact) }}" placeholder="email atau nomor telepon"
               class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block font-label text-label-md text-light-on-surface">Deskripsi <span class="text-light-error">*</span></label>
        <textarea id="description" name="description" rows="5" required
                  class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint focus:outline-none">{{ old('description', $training->description) }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label for="image" class="block font-label text-label-md text-light-on-surface">Gambar Poster (maks. 2 MB)</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
               class="mt-1.5 block w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-sm">
        @if ($isEdit && $imageUrl)
            <div class="mt-3 flex flex-wrap items-center gap-4">
                <img src="{{ $imageUrl }}" alt="{{ $training->title }}" class="h-24 w-36 rounded border border-light-outline-variant object-cover">
                <label class="inline-flex items-center gap-2 text-body-sm text-light-on-surface-variant">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-light-outline-variant">
                    Hapus gambar saat ini
                </label>
            </div>
        @endif
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2.5 font-label text-label-md text-light-on-surface">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $training->is_published))
                   class="h-4 w-4 rounded border-light-outline-variant text-light-primary">
            Publikasikan (tampil di halaman publik)
        </label>
    </div>
</div>
