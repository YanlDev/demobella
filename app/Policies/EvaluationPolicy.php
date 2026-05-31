<?php

namespace App\Policies;

use App\Models\Evaluation;
use App\Models\User;

class EvaluationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'docente']);
    }

    public function view(User $user, Evaluation $evaluation): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('docente') && $evaluation->group->docente_id === $user->teacher?->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'docente']);
    }

    public function update(User $user, Evaluation $evaluation): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('docente') && $evaluation->group->docente_id === $user->teacher?->id;
    }

    public function delete(User $user, Evaluation $evaluation): bool
    {
        return $user->hasRole('admin');
    }
}
