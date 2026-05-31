<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    public function __construct(
        private BalanceCalculator $balanceCalculator
    ) {}

    public function enroll(Student $student, Group $group, float $precioAcordado): Enrollment
    {
        return DB::transaction(function () use ($student, $group, $precioAcordado) {
            $grupo = Group::lockForUpdate()->findOrFail($group->id);

            $ocupados = Enrollment::where('grupo_id', $grupo->id)
                ->where('estado', '!=', EnrollmentStatus::RETIRADO->value)
                ->count();

            if ($ocupados >= $grupo->cupos) {
                throw new \RuntimeException("El grupo {$grupo->codigo} no tiene cupos disponibles.");
            }

            return Enrollment::create([
                'estudiante_id' => $student->id,
                'grupo_id' => $grupo->id,
                'precio_acordado' => $precioAcordado,
                'estado' => EnrollmentStatus::ACTIVO,
                'fecha_inscripcion' => now()->toDateString(),
            ]);
        });
    }

    public function pendingBalance(Enrollment $enrollment): float
    {
        return $this->balanceCalculator->pendingBalance($enrollment);
    }
}
