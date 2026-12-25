<?php

namespace App\Policies;

use App\Models\User;

/**
 * Berita, pengumuman, dan pelatihan dapat dikelola admin maupun editor.
 */
class EditorialContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function delete(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
