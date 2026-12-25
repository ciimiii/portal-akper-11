<x-layouts.admin title="Manajemen Pengguna">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-label text-label-md uppercase tracking-wide text-light-primary">Admin</p>
            <h1 class="mt-1 font-headline text-headline-lg text-light-primary">Manajemen Pengguna</h1>
            <p class="mt-1 text-body-md text-light-on-surface-variant">Daftar akun admin dan editor portal.</p>
        </div>
        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-light-primary px-5 py-2.5 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
            Tambah Pengguna
        </a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="grid gap-3 rounded-lg border border-light-outline-variant bg-light-surface p-4 shadow-card sm:grid-cols-12">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau email..."
               class="rounded border border-light-outline-variant px-3.5 py-2 text-body-md focus:border-light-primary focus:outline-none sm:col-span-7">
        <select name="role" class="rounded border border-light-outline-variant px-3 py-2 text-body-md focus:border-light-primary focus:outline-none sm:col-span-3">
            <option value="">Semua Peran</option>
            <option value="admin" @selected($role === 'admin')>Admin</option>
            <option value="editor" @selected($role === 'editor')>Editor</option>
        </select>
        <button type="submit" class="rounded-full bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary hover:bg-light-primary-container sm:col-span-2">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-light-outline-variant bg-light-surface shadow-card">
        <table class="w-full min-w-[640px] text-left text-body-md">
            <thead class="bg-light-surface-container-low font-label text-label-md text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Peran</th>
                    <th class="px-4 py-3">Terdaftar</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-4 py-3 font-label text-label-lg">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-light-primary-tint px-2.5 py-1 font-label text-label-md text-light-on-primary-tint">
                                {{ $user->isAdmin() ? 'Admin' : 'Editor' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $user->created_at?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="rounded-full border border-light-outline-variant px-3 py-1 font-label text-label-sm text-light-primary hover:bg-light-primary-tint">Ubah</a>
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full border border-light-error/30 px-3 py-1 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-light-on-surface-variant">Belum ada pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
</x-layouts.admin>
