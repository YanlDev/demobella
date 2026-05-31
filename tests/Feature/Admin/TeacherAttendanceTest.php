<?php

use App\Enums\AttendanceStatus;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('teacher attendance can be created with factory', function () {
    $teacher = Teacher::factory()->create();

    $attendance = TeacherAttendance::factory()->create([
        'docente_id' => $teacher->id,
        'estado' => 'presente',
    ]);

    expect($attendance->estado)->toBe(AttendanceStatus::PRESENTE);
});

test('teacher attendance status helpers', function () {
    $teacher = Teacher::factory()->create();
    $attendance = TeacherAttendance::factory()->create(['estado' => AttendanceStatus::TARDANZA]);

    expect($attendance->isPresent())->toBeFalse();
    expect($attendance->isLate())->toBeTrue();
    expect($attendance->isAbsent())->toBeFalse();
});

test('teacher attendance belongs to teacher', function () {
    $teacher = Teacher::factory()->create();
    $attendance = TeacherAttendance::factory()->create(['docente_id' => $teacher->id]);

    expect($attendance->teacher->id)->toBe($teacher->id);
});

test('teacher attendance can have null sesion_id initially', function () {
    $teacher = Teacher::factory()->create();
    $attendance = TeacherAttendance::factory()->create(['sesion_id' => null]);

    expect($attendance->sesion_id)->toBeNull();
});
