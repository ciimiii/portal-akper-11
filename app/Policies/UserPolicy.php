<?php

namespace App\Policies;

/**
 * Manajemen pengguna hanya untuk admin (editor ditolak 403).
 */
class UserPolicy extends AdminOnlyPolicy
{
}
