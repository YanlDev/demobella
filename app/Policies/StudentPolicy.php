<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function view(User $user, Student $student): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function update(User $user, Student $student): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function delete(User $user, Student $student): bool
    {
        return $user->hasRole('admin');
    }
}
