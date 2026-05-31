<?php

use App\Models\Course;
use App\Models\Evaluation;
use App\Models\Group;
use App\Models\Rubric;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('evaluation can be created with factory', function () {
    $evaluation = Evaluation::factory()->create([
        'fecha' => '2026-05-15',
    ]);

    expect($evaluation->fecha->toDateString())->toBe('2026-05-15');
});

test('evaluation belongs to group', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);

    $evaluation = Evaluation::factory()->create(['grupo_id' => $group->id]);

    expect($evaluation->group->id)->toBe($group->id);
});

test('evaluation belongs to rubric', function () {
    $rubric = Rubric::factory()->create();

    $evaluation = Evaluation::factory()->create(['rubrica_id' => $rubric->id]);

    expect($evaluation->rubric->id)->toBe($rubric->id);
});

test('evaluation has grades', function () {
    $evaluation = Evaluation::factory()->create();

    expect($evaluation->grades)->toHaveCount(0);
});

test('evaluation rubrica snapshot is cast to array', function () {
    $snapshot = [
        'rubrica_id' => 1,
        'rubrica_nombre' => 'Test',
        'criterios' => [
            ['id' => 1, 'nombre' => 'Técnica', 'puntaje_max' => 20, 'peso' => 0.5],
        ],
    ];

    $evaluation = Evaluation::factory()->create([
        'rubrica_snapshot' => $snapshot,
    ]);

    expect($evaluation->rubrica_snapshot)->toBeArray();
    expect($evaluation->rubrica_snapshot['rubrica_nombre'])->toBe('Test');
});

test('evaluation get criteria from snapshot', function () {
    $snapshot = [
        'rubrica_id' => 1,
        'rubrica_nombre' => 'Test',
        'criterios' => [
            ['id' => 1, 'nombre' => 'Técnica', 'puntaje_max' => 20, 'peso' => 0.5],
            ['id' => 2, 'nombre' => 'Presentación', 'puntaje_max' => 20, 'peso' => 0.5],
        ],
    ];

    $evaluation = Evaluation::factory()->create([
        'rubrica_snapshot' => $snapshot,
    ]);

    expect($evaluation->criteria)->toHaveCount(2);
});

test('evaluation get criterio by snapshot id', function () {
    $snapshot = [
        'rubrica_id' => 1,
        'rubrica_nombre' => 'Test',
        'criterios' => [
            ['id' => 1, 'nombre' => 'Técnica', 'puntaje_max' => 20, 'peso' => 0.5],
            ['id' => 2, 'nombre' => 'Presentación', 'puntaje_max' => 20, 'peso' => 0.5],
        ],
    ];

    $evaluation = Evaluation::factory()->create([
        'rubrica_snapshot' => $snapshot,
    ]);

    $criterio = $evaluation->getCriterioBySnapshotId(1);
    expect($criterio['nombre'])->toBe('Técnica');

    $criterioNotFound = $evaluation->getCriterioBySnapshotId(999);
    expect($criterioNotFound)->toBeNull();
});
