<?php

namespace App\Services;

use App\Models\Group;

class ProgressTracker
{
    public function progressPercentage(Group $group): float
    {
        if ($group->sesiones_previstas === 0) {
            return 0.0;
        }

        $sesionesDictadas = $group->classSessions()->count();

        return round(($sesionesDictadas / $group->sesiones_previstas) * 100, 2);
    }

    public function sessionsRemaining(Group $group): int
    {
        $sesionesDictadas = $group->classSessions()->count();

        return max(0, $group->sesiones_previstas - $sesionesDictadas);
    }
}
