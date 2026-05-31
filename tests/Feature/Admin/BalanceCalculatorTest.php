<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\BalanceCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('pending balance is calculated correctly', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $enrollment = Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group->id, 'precio_acordado' => 500]);

    $calculator = new BalanceCalculator;
    $balance = $calculator->pendingBalance($enrollment);

    expect($balance)->toBe(500.0);
});

test('total paid is sum of payments', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $enrollment = Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group->id, 'precio_acordado' => 500]);

    Payment::factory()->create(['matricula_id' => $enrollment->id, 'monto' => 200]);
    Payment::factory()->create(['matricula_id' => $enrollment->id, 'monto' => 150]);

    $calculator = new BalanceCalculator;
    $totalPaid = $calculator->totalPaid($enrollment);

    expect($totalPaid)->toBe(350.0);
});

test('is fully paid returns false when there is pending balance', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $enrollment = Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group->id, 'precio_acordado' => 500]);

    $calculator = new BalanceCalculator;
    $result = $calculator->isFullyPaid($enrollment);

    expect($result)->toBeFalse();
});

test('is fully paid returns true when balance is zero', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $enrollment = Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group->id, 'precio_acordado' => 500]);

    Payment::factory()->create(['matricula_id' => $enrollment->id, 'monto' => 500]);

    $calculator = new BalanceCalculator;
    $result = $calculator->isFullyPaid($enrollment);

    expect($result)->toBeTrue();
});
