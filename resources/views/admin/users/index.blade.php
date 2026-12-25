<x-layouts.admin title="Manajemen Pengguna">
    <div class="space-y-6">
        <div>
            <p class="font-label text-label-md uppercase tracking-wide text-light-primary">Admin</p>
            <h1 class="mt-1 font-headline text-headline-lg text-light-primary">Manajemen Pengguna</h1>
            <p class="mt-2 text-body-md text-light-on-surface-variant">Daftar akun admin dan editor portal.</p>
        </div>

        <div class="overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface shadow-[var(--shadow-card)]">
            <table class="w-full min-w-[560px] text-left text-body-md">
                <thead class="bg-light-surface-container-low font-label text-label-md text-light-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Terdaftar</th>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-light-on-surface-variant">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
</x-layouts.admin>
