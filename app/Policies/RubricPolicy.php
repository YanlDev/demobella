<?php

namespace App\Policies;

use App\Models\Rubric;
use App\Models\User;

class RubricPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'docente']);
    }

    public function view(User $user, Rubric $rubric): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('docente') && $rubric->creado_por === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'docente']);
    }

    public function update(User $user, Rubric $rubric): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('docente') && $rubric->creado_por === $user->id && ! $rubric->hasEvaluations();
    }

    public function approve(User $user, Rubric $rubric): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Rubric $rubric): bool
    {
        if ($user->hasRole('admin')) {
            return ! $rubric->hasEvaluations();
        }

        return false;
    }
}
