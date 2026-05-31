<?php

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\Group;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('attendance can be created with factory', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $session = ClassSession::factory()->create(['grupo_id' => $group->id]);
    $student = Student::factory()->create();

    $attendance = Attendance::factory()->create([
        'sesion_id' => $session->id,
        'estudiante_id' => $student->id,
        'estado' => AttendanceStatus::PRESENTE,
    ]);

    expect($attendance->estado)->toBe(AttendanceStatus::PRESENTE);
});

test('attendance belongs to class session', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $session = ClassSession::factory()->create(['grupo_id' => $group->id]);
    $student = Student::factory()->create();

    $attendance = Attendance::factory()->create([
        'sesion_id' => $session->id,
        'estudiante_id' => $student->id,
    ]);

    expect($attendance->classSession->id)->toBe($session->id);
});

test('attendance belongs to student', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $session = ClassSession::factory()->create(['grupo_id' => $group->id]);
    $student = Student::factory()->create();

    $attendance = Attendance::factory()->create([
        'sesion_id' => $session->id,
        'estudiante_id' => $student->id,
    ]);

    expect($attendance->student->id)->toBe($student->id);
});

test('attendance status helpers work correctly', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $session = ClassSession::factory()->create(['grupo_id' => $group->id]);
    $student1 = Student::factory()->create();
    $student2 = Student::factory()->create();
    $student3 = Student::factory()->create();

    $attendancePresente = Attendance::factory()->create([
        'sesion_id' => $session->id,
        'estudiante_id' => $student1->id,
        'estado' => AttendanceStatus::PRESENTE,
    ]);
    expect($attendancePresente->isPresent())->toBeTrue();
    expect($attendancePresente->isLate())->toBeFalse();
    expect($attendancePresente->isAbsent())->toBeFalse();

    $attendanceTardanza = Attendance::factory()->create([
        'sesion_id' => $session->id,
        'estudiante_id' => $student2->id,
        'estado' => AttendanceStatus::TARDANZA,
    ]);
    expect($attendanceTardanza->isPresent())->toBeFalse();
    expect($attendanceTardanza->isLate())->toBeTrue();
    expect($attendanceTardanza->isAbsent())->toBeFalse();

    $attendanceFalta = Attendance::factory()->create([
        'sesion_id' => $session->id,
        'estudiante_id' => $student3->id,
        'estado' => AttendanceStatus::FALTA,
    ]);
    expect($attendanceFalta->isPresent())->toBeFalse();
    expect($attendanceFalta->isLate())->toBeFalse();
    expect($attendanceFalta->isAbsent())->toBeTrue();
});
