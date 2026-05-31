<?php

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\Group;
use App\Models\Module;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('course can be created with factory', function () {
    $course = Course::factory()->create([
        'nombre' => 'Barbería Profesional',
        'duracion_horas' => 40,
        'precio_base' => 800,
    ]);

    expect($course->nombre)->toBe('Barbería Profesional');
    expect($course->duracion_horas)->toBe(40);
});

test('course slug is auto-generated from nombre', function () {
    $course = Course::factory()->create([
        'nombre' => 'Colorimetría Avanzada',
    ]);

    expect($course->slug)->toBe('colorimetria-avanzada');
});

test('course can have modules', function () {
    $course = Course::factory()->create();
    Module::factory()->count(3)->create(['curso_id' => $course->id]);

    expect($course->fresh()->modules)->toHaveCount(3);
});

test('course modules are ordered by orden', function () {
    $course = Course::factory()->create();

    Module::factory()->create(['curso_id' => $course->id, 'nombre' => 'Tercer modulo', 'orden' => 3]);
    Module::factory()->create(['curso_id' => $course->id, 'nombre' => 'Primer modulo', 'orden' => 1]);
    Module::factory()->create(['curso_id' => $course->id, 'nombre' => 'Segundo modulo', 'orden' => 2]);

    expect($course->fresh()->modules->first()->nombre)->toBe('Primer modulo');
});

test('course status can be set via enum', function () {
    $course = Course::factory()->create(['estado' => CourseStatus::INACTIVO]);

    expect($course->estado)->toBe(CourseStatus::INACTIVO);
    expect($course->isActivo())->toBeFalse();
});

test('visible_en_web defaults to false', function () {
    $course = Course::factory()->create();

    expect($course->visible_en_web)->toBeFalse();
});

test('course is activo by default', function () {
    $course = Course::factory()->create();

    expect($course->isActivo())->toBeTrue();
});

test('course has many groups', function () {
    $course = Course::factory()->create();
    Group::factory()->count(2)->create(['curso_id' => $course->id]);

    expect($course->groups)->toHaveCount(2);
});
