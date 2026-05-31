<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('enrollment can be created', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);

    $enrollment = Enrollment::factory()->create([
        'estudiante_id' => $student->id,
        'grupo_id' => $group->id,
        'precio_acordado' => 800,
    ]);

    expect($enrollment->student->id)->toBe($student->id);
});

test('student cannot enroll twice to the same group', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);

    Enrollment::factory()->create([
        'estudiante_id' => $student->id,
        'grupo_id' => $group->id,
    ]);

    $this->assertDatabaseHas('matriculas', [
        'estudiante_id' => $student->id,
        'grupo_id' => $group->id,
    ]);
});

test('enrollment calculates pending balance correctly', function () {
    $enrollment = Enrollment::factory()->create(['precio_acordado' => 500]);

    expect($enrollment->pendingBalance())->toBe(500.0);
});

test('enrollment has payments', function () {
    $enrollment = Enrollment::factory()->hasPayments(3)->create();

    expect($enrollment->payments)->toHaveCount(3);
});

test('enrollment total paid calculation', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $enrollment = Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group->id, 'precio_acordado' => 500]);

    Payment::factory()->create(['matricula_id' => $enrollment->id, 'monto' => 200]);
    Payment::factory()->create(['matricula_id' => $enrollment->id, 'monto' => 150]);

    expect($enrollment->fresh()->totalPaid())->toBe(350.0);
});

test('enrollment pending balance after payments', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $enrollment = Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group->id, 'precio_acordado' => 500]);

    Payment::factory()->create(['matricula_id' => $enrollment->id, 'monto' => 200]);

    expect($enrollment->fresh()->pendingBalance())->toBe(300.0);
});

test('enrollment is fully paid when balance is zero', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $enrollment = Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group->id, 'precio_acordado' => 500]);

    Payment::factory()->create(['matricula_id' => $enrollment->id, 'monto' => 500]);

    expect($enrollment->fresh()->isFullyPaid())->toBeTrue();
});
