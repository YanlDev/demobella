<?php

namespace App\Policies;

use App\Models\Teacher;
use App\Models\User;

class TeacherPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function view(User $user, Teacher $teacher): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('recepcionista')) {
            return true;
        }

        if ($user->hasRole('docente')) {
            return $teacher->id === $user->teacher?->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Teacher $teacher): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Teacher $teacher): bool
    {
        return $user->hasRole('admin');
    }
}
