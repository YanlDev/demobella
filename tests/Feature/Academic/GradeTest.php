<?php

use App\Models\Evaluation;
use App\Models\EvaluationGrade;
use App\Models\Student;
use App\Services\GradeCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('grade calculator computes weighted average correctly', function () {
    $snapshot = [
        'rubrica_id' => 1,
        'rubrica_nombre' => 'Test Rubric',
        'criterios' => [
            ['id' => 1, 'nombre' => 'Técnica', 'puntaje_max' => 20, 'peso' => 0.5],
            ['id' => 2, 'nombre' => 'Presentación', 'puntaje_max' => 20, 'peso' => 0.5],
        ],
    ];

    $evaluation = Evaluation::factory()->create(['rubrica_snapshot' => $snapshot]);
    $student = Student::factory()->create();

    EvaluationGrade::factory()->create([
        'evaluacion_id' => $evaluation->id,
        'estudiante_id' => $student->id,
        'criterio_snapshot_id' => 1,
        'nota' => 16,
    ]);
    EvaluationGrade::factory()->create([
        'evaluacion_id' => $evaluation->id,
        'estudiante_id' => $student->id,
        'criterio_snapshot_id' => 2,
        'nota' => 18,
    ]);

    $calculator = new GradeCalculator;
    $resultados = $calculator->calcular($evaluation);

    expect($resultados[$student->id])->toBe(17.0);
});

test('grade calculator ignores modified rubric weights', function () {
    $snapshot = [
        'rubrica_id' => 1,
        'rubrica_nombre' => 'Test Rubric',
        'criterios' => [
            ['id' => 1, 'nombre' => 'Técnica', 'puntaje_max' => 20, 'peso' => 0.8],
            ['id' => 2, 'nombre' => 'Presentación', 'puntaje_max' => 20, 'peso' => 0.2],
        ],
    ];

    $evaluation = Evaluation::factory()->create(['rubrica_snapshot' => $snapshot]);
    $student = Student::factory()->create();

    EvaluationGrade::factory()->create([
        'evaluacion_id' => $evaluation->id,
        'estudiante_id' => $student->id,
        'criterio_snapshot_id' => 1,
        'nota' => 10,
    ]);
    EvaluationGrade::factory()->create([
        'evaluacion_id' => $evaluation->id,
        'estudiante_id' => $student->id,
        'criterio_snapshot_id' => 2,
        'nota' => 20,
    ]);

    $calculator = new GradeCalculator;
    $resultados = $calculator->calcular($evaluation);

    expect($resultados[$student->id])->toBe(12.0);
});

test('grade calculator promedio general', function () {
    $snapshot = [
        'rubrica_id' => 1,
        'rubrica_nombre' => 'Test Rubric',
        'criterios' => [
            ['id' => 1, 'nombre' => 'Técnica', 'puntaje_max' => 20, 'peso' => 1.0],
        ],
    ];

    $evaluation = Evaluation::factory()->create(['rubrica_snapshot' => $snapshot]);
    $student1 = Student::factory()->create();
    $student2 = Student::factory()->create();

    EvaluationGrade::factory()->create([
        'evaluacion_id' => $evaluation->id,
        'estudiante_id' => $student1->id,
        'criterio_snapshot_id' => 1,
        'nota' => 15,
    ]);
    EvaluationGrade::factory()->create([
        'evaluacion_id' => $evaluation->id,
        'estudiante_id' => $student2->id,
        'criterio_snapshot_id' => 1,
        'nota' => 19,
    ]);

    $calculator = new GradeCalculator;
    $promedio = $calculator->promedioGeneral($evaluation);

    expect($promedio)->toBe(17.0);
});

test('grade calculator returns empty when no grades', function () {
    $snapshot = [
        'rubrica_id' => 1,
        'rubrica_nombre' => 'Test Rubric',
        'criterios' => [
            ['id' => 1, 'nombre' => 'Técnica', 'puntaje_max' => 20, 'peso' => 1.0],
        ],
    ];

    $evaluation = Evaluation::factory()->create(['rubrica_snapshot' => $snapshot]);

    $calculator = new GradeCalculator;
    $resultados = $calculator->calcular($evaluation);

    expect($resultados)->toBeEmpty();
});
