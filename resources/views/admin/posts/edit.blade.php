<x-layouts.admin :title="'Ubah ' . $label">
    <div>
        <a href="{{ route('admin.posts.index', ['type' => $type]) }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-primary hover:underline">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            Kembali ke Daftar {{ $label }}
        </a>
        <h1 class="mt-2 font-headline text-headline-lg text-light-primary">Ubah {{ $label }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.posts.update', ['type' => $type, 'post' => $post]) }}" enctype="multipart/form-data"
          class="space-y-6 rounded-lg border border-light-outline-variant bg-light-surface p-6 shadow-card">
        @csrf
        @method('PUT')
        @include('admin.posts._form')
        <div class="flex flex-wrap items-center gap-3 border-t border-light-outline-variant pt-4">
            <button type="submit" class="rounded-full bg-light-primary px-6 py-2.5 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">Simpan Perubahan</button>
            <a href="{{ route('admin.posts.index', ['type' => $type]) }}" class="rounded-full border border-light-outline-variant px-6 py-2.5 font-label text-label-md text-light-on-surface hover:bg-light-surface-container-low">Batal</a>
        </div>
    </form>
</x-layouts.admin>
