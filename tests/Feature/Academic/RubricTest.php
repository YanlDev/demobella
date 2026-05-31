<?php

use App\Models\Course;
use App\Models\Rubric;
use App\Models\RubricCriterion;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('rubric can be created with factory', function () {
    $rubric = Rubric::factory()->create([
        'nombre' => 'Evaluación práctica corte fade',
    ]);

    expect($rubric->nombre)->toBe('Evaluación práctica corte fade');
    expect($rubric->aprobada)->toBeTrue();
    expect($rubric->activa)->toBeTrue();
});

test('rubric can have criteria', function () {
    $rubric = Rubric::factory()->create();
    RubricCriterion::factory()->count(3)->create(['rubrica_id' => $rubric->id]);

    expect($rubric->fresh()->criteria)->toHaveCount(3);
});

test('rubric belongs to course', function () {
    $course = Course::factory()->create();
    $rubric = Rubric::factory()->create(['curso_id' => $course->id]);

    expect($rubric->course->id)->toBe($course->id);
});

test('rubric can be pending approval', function () {
    $rubric = Rubric::factory()->pending()->create();

    expect($rubric->isApproved())->toBeFalse();
    expect($rubric->canBeUsed())->toBeFalse();
});

test('rubric approved and active can be used', function () {
    $rubric = Rubric::factory()->create([
        'aprobada' => true,
        'activa' => true,
    ]);

    expect($rubric->isApproved())->toBeTrue();
    expect($rubric->canBeUsed())->toBeTrue();
});

test('rubric inactive cannot be used', function () {
    $rubric = Rubric::factory()->inactive()->create();

    expect($rubric->canBeUsed())->toBeFalse();
});

test('rubric has evaluations', function () {
    $rubric = Rubric::factory()->create();

    expect($rubric->evaluations)->toHaveCount(0);
});

test('rubric criteria are ordered by orden', function () {
    $rubric = Rubric::factory()->create();

    RubricCriterion::factory()->create(['rubrica_id' => $rubric->id, 'nombre' => 'Tercer', 'orden' => 3]);
    RubricCriterion::factory()->create(['rubrica_id' => $rubric->id, 'nombre' => 'Primer', 'orden' => 1]);
    RubricCriterion::factory()->create(['rubrica_id' => $rubric->id, 'nombre' => 'Segundo', 'orden' => 2]);

    expect($rubric->fresh()->criteria->first()->nombre)->toBe('Primer');
});

test('rubric build snapshot returns correct structure', function () {
    $rubric = Rubric::factory()->create(['nombre' => 'Test Rubric']);
    RubricCriterion::factory()->create([
        'rubrica_id' => $rubric->id,
        'nombre' => 'Técnica',
        'puntaje_max' => 20,
        'peso' => 0.5,
        'orden' => 1,
    ]);
    RubricCriterion::factory()->create([
        'rubrica_id' => $rubric->id,
        'nombre' => 'Presentación',
        'puntaje_max' => 20,
        'peso' => 0.5,
        'orden' => 2,
    ]);

    $snapshot = $rubric->buildSnapshot();

    expect($snapshot)->toHaveKey('rubrica_id', $rubric->id);
    expect($snapshot)->toHaveKey('rubrica_nombre', 'Test Rubric');
    expect($snapshot['criterios'])->toHaveCount(2);
    expect($snapshot['criterios'][0]['nombre'])->toBe('Técnica');
    expect($snapshot['criterios'][0]['peso'])->toBe(0.5);
});
