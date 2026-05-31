<?php

use App\Enums\PaymentMethod;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('payment can be created with factory', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $enrollment = Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group->id]);

    $payment = Payment::factory()->create([
        'matricula_id' => $enrollment->id,
        'monto' => 200,
        'metodo' => 'yape',
    ]);

    expect($payment->metodo)->toBe(PaymentMethod::YAPE);
});

test('payment methods are valid enum values', function () {
    foreach (['efectivo', 'transferencia', 'yape', 'plin'] as $method) {
        $course = Course::factory()->create();
        $teacher = Teacher::factory()->create();
        $student = Student::factory()->create();
        $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
        $enrollment = Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group->id]);

        $payment = Payment::factory()->create(['matricula_id' => $enrollment->id, 'metodo' => $method]);
        expect($payment->metodo)->toBe(PaymentMethod::from($method));
    }
});

test('payment belongs to enrollment', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $enrollment = Enrollment::factory()->create(['estudiante_id' => $student->id, 'grupo_id' => $group->id]);
    $payment = Payment::factory()->create(['matricula_id' => $enrollment->id]);

    expect($payment->enrollment->id)->toBe($enrollment->id);
});
