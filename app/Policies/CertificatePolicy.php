<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;

class CertificatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function view(User $user, Certificate $certificate): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function download(User $user, Certificate $certificate): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function regenerate(User $user, Certificate $certificate): bool
    {
        return $user->hasRole('admin');
    }
}
