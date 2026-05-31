<?php

namespace App\Services;

use App\Models\Evaluation;

class GradeCalculator
{
    public function calcular(Evaluation $evaluacion): array
    {
        $snapshot = $evaluacion->rubrica_snapshot;
        $criterios = collect($snapshot['criterios'] ?? [])->keyBy('id');

        $notas = $evaluacion->grades->groupBy('estudiante_id');

        $resultados = [];

        foreach ($notas as $estudianteId => $notasEstudiante) {
            $sumPonderada = 0;
            $sumPesos = 0;

            foreach ($notasEstudiante as $nota) {
                $criterio = $criterios->get($nota->criterio_snapshot_id);
                if ($criterio) {
                    $sumPonderada += (float) $nota->nota * (float) $criterio['peso'];
                    $sumPesos += (float) $criterio['peso'];
                }
            }

            $promedio = $sumPesos > 0 ? round($sumPonderada / $sumPesos, 2) : 0;
            $resultados[$estudianteId] = $promedio;
        }

        return $resultados;
    }

    public function promedioGeneral(Evaluation $evaluacion): float
    {
        $promedios = $this->calcular($evaluacion);
        if (empty($promedios)) {
            return 0.0;
        }

        return round(array_sum($promedios) / count($promedios), 2);
    }
}
