<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('group can be created with factory', function () {
    $group = Group::factory()->create([
        'codigo' => 'BARB-2026-MAR-MAN',
        'aula' => 'Aula 1',
        'cupos' => 15,
    ]);

    expect($group->codigo)->toBe('BARB-2026-MAR-MAN');
    expect($group->cupos)->toBe(15);
});

test('group has available slots initially', function () {
    $group = Group::factory()->create(['cupos' => 5]);

    expect($group->hasAvailableSlots())->toBeTrue();
    expect($group->isFull())->toBeFalse();
});

test('group becomes full when cupos reached', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id, 'cupos' => 2]);

    $student1 = Student::factory()->create();
    $student2 = Student::factory()->create();

    Enrollment::factory()->create(['grupo_id' => $group->id, 'estudiante_id' => $student1->id, 'precio_acordado' => 500, 'fecha_inscripcion' => now()]);
    Enrollment::factory()->create(['grupo_id' => $group->id, 'estudiante_id' => $student2->id, 'precio_acordado' => 500, 'fecha_inscripcion' => now()]);

    expect($group->fresh()->isFull())->toBeTrue();
});

test('group belongs to course', function () {
    $course = Course::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id]);

    expect($group->course->id)->toBe($course->id);
});

test('group belongs to teacher', function () {
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['docente_id' => $teacher->id]);

    expect($group->teacher->id)->toBe($teacher->id);
});

test('group enrolled count only counts active enrollments', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id, 'cupos' => 5]);
    $student1 = Student::factory()->create();
    $student2 = Student::factory()->create();

    Enrollment::factory()->create(['grupo_id' => $group->id, 'estudiante_id' => $student1->id, 'precio_acordado' => 500, 'fecha_inscripcion' => now()]);
    Enrollment::factory()->create(['grupo_id' => $group->id, 'estudiante_id' => $student2->id, 'precio_acordado' => 500, 'fecha_inscripcion' => now(), 'estado' => 'retirado']);

    expect($group->fresh()->enrolledCount())->toBe(1);
});
