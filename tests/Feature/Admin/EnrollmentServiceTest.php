<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\BalanceCalculator;
use App\Services\EnrollmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('enrollment service throws when group is full', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id, 'cupos' => 1]);

    $student1 = Student::factory()->create();
    $student2 = Student::factory()->create();

    $service = new EnrollmentService(new BalanceCalculator);

    $service->enroll($student1, $group, 500);

    expect(fn () => $service->enroll($student2, $group, 500))
        ->toThrow(RuntimeException::class, 'no tiene cupos disponibles');
});

test('enrollment service creates enrollment successfully', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id, 'cupos' => 10]);
    $student = Student::factory()->create();

    $service = new EnrollmentService(new BalanceCalculator);
    $enrollment = $service->enroll($student, $group, 800);

    expect($enrollment)->toBeInstanceOf(Enrollment::class);
    expect($enrollment->student->id)->toBe($student->id);
});

test('enrollment service respects retired students count', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id, 'cupos' => 2]);

    $student1 = Student::factory()->create();
    $student2 = Student::factory()->create();
    $student3 = Student::factory()->create();

    $service = new EnrollmentService(new BalanceCalculator);

    $service->enroll($student1, $group, 500);
    $enrollment2 = $service->enroll($student2, $group, 500);
    $enrollment2->update(['estado' => 'retirado']);

    $service->enroll($student3, $group, 500);

    expect($group->fresh()->enrolledCount())->toBe(2);
});
