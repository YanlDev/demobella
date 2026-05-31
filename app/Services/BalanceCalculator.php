<?php

namespace App\Services;

use App\Models\Enrollment;

class BalanceCalculator
{
    public function pendingBalance(Enrollment $enrollment): float
    {
        return (float) $enrollment->precio_acordado - $this->totalPaid($enrollment);
    }

    public function totalPaid(Enrollment $enrollment): float
    {
        return (float) $enrollment->payments()->sum('monto');
    }

    public function isFullyPaid(Enrollment $enrollment): bool
    {
        return $this->pendingBalance($enrollment) <= 0;
    }
}
