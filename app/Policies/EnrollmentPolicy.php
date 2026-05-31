<?php

namespace App\Policies;

use App\Models\Enrollment;
use App\Models\User;

class EnrollmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function view(User $user, Enrollment $enrollment): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('docente')) {
            return $enrollment->group->docente_id === $user->teacher?->id;
        }

        return $user->hasRole('recepcionista');
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function update(User $user, Enrollment $enrollment): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function delete(User $user, Enrollment $enrollment): bool
    {
        return $user->hasRole('admin');
    }
}
