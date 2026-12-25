@php
    $isEdit = $user->exists;
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="block font-label text-label-md text-light-on-surface">Nama Lengkap <span class="text-light-error">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="email" class="block font-label text-label-md text-light-on-surface">Email <span class="text-light-error">*</span></label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div class="md:col-span-2">
        <label for="role" class="block font-label text-label-md text-light-on-surface">Peran <span class="text-light-error">*</span></label>
        <select id="role" name="role" required class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
            <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor (Berita, Pengumuman, Pelatihan)</option>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (Seluruh Modul &amp; Pengguna)</option>
        </select>
    </div>
    <div>
        <label for="password" class="block font-label text-label-md text-light-on-surface">
            Kata Sandi @unless($isEdit)<span class="text-light-error">*</span>@endunless
        </label>
        <input type="password" id="password" name="password" {{ $isEdit ? '' : 'required' }} autocomplete="new-password"
               placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
    <div>
        <label for="password_confirmation" class="block font-label text-label-md text-light-on-surface">
            Konfirmasi Kata Sandi @unless($isEdit)<span class="text-light-error">*</span>@endunless
        </label>
        <input type="password" id="password_confirmation" name="password_confirmation" {{ $isEdit ? '' : 'required' }} autocomplete="new-password"
               class="mt-1.5 w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md focus:border-light-primary focus:outline-none">
    </div>
</div>
