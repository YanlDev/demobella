<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;

class GroupPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'docente']);
    }

    public function view(User $user, Group $group): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('docente') && $group->docente_id === $user->teacher?->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Group $group): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Group $group): bool
    {
        return $user->hasRole('admin');
    }
}
