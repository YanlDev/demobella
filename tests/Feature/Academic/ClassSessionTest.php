<?php

use App\Models\ClassSession;
use App\Models\Course;
use App\Models\Group;
use App\Models\Teacher;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('class session can be created with factory', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);

    $session = ClassSession::factory()->create([
        'grupo_id' => $group->id,
        'numero_sesion' => 1,
        'tema' => 'Corte básico',
    ]);

    expect($session->numero_sesion)->toBe(1);
    expect($session->tema)->toBe('Corte básico');
});

test('class session belongs to group', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $session = ClassSession::factory()->create(['grupo_id' => $group->id]);

    expect($session->group->id)->toBe($group->id);
});

test('class session has many attendances', function () {
    $session = ClassSession::factory()->create();

    expect($session->attendances)->toHaveCount(0);
});

test('class session has many teacher attendances', function () {
    $session = ClassSession::factory()->create();

    expect($session->teacherAttendances)->toHaveCount(0);
});

test('class session fecha is cast to date', function () {
    $session = ClassSession::factory()->create(['fecha' => '2026-05-15']);

    expect($session->fecha)->toBeInstanceOf(CarbonImmutable::class);
});
