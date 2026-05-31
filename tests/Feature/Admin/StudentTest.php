<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('student can be created with factory', function () {
    $student = Student::factory()->create([
        'dni' => '12345678',
        'nombres' => 'Juan',
        'apellidos' => 'Pérez',
    ]);

    expect($student->dni)->toBe('12345678');
    expect($student->nombres)->toBe('Juan');
});

test('student full name accessor', function () {
    $student = Student::factory()->create([
        'nombres' => 'María',
        'apellidos' => 'García',
    ]);

    expect($student->fullName())->toBe('María García');
});

test('student has optional fields', function () {
    $student = Student::factory()->create([
        'apoderado_nombre' => 'Carlos Pérez',
        'apoderado_celular' => '987654321',
        'observaciones' => 'Alergia al polvo',
    ]);

    expect($student->apoderado_nombre)->toBe('Carlos Pérez');
    expect($student->observaciones)->toBe('Alergia al polvo');
});

test('student has many enrollments', function () {
    $student = Student::factory()->create();
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $group1 = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $group2 = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);

    Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group1->id]);
    Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group2->id]);

    expect($student->enrollments)->toHaveCount(2);
});
