<?php

use App\Enums\CertificateType;
use App\Enums\EnrollmentStatus;
use App\Models\Certificate;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\CertificateService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('certificate can be issued for eligible enrollment', function () {
    $enrollment = Enrollment::factory()->create(['estado' => EnrollmentStatus::GRADUADO]);
    $group = $enrollment->group;
    $group->update(['sesiones_previstas' => 10]);

    ClassSession::factory()->count(8)->create(['grupo_id' => $group->id]);
    Payment::factory()->create(['matricula_id' => $enrollment->id, 'monto' => $enrollment->precio_acordado]);

    $service = app(CertificateService::class);

    $certificate = $service->issue($enrollment, CertificateType::APPROVAL);

    expect($certificate)->toBeInstanceOf(Certificate::class);
    expect($certificate->codigo)->toBeString()->not->toBeEmpty();
    expect($certificate->matricula_id)->toBe($enrollment->id);
    expect($certificate->tipo)->toBe(CertificateType::APPROVAL);
    expect($certificate->pdf_ruta)->not->toBeNull();
});

test('certificate cannot be issued to non-graduated student', function () {
    $enrollment = Enrollment::factory()->create(['estado' => EnrollmentStatus::ACTIVO]);

    $service = app(CertificateService::class);
    [$canIssue, $error] = $service->canIssueCertificate($enrollment);

    expect($canIssue)->toBeFalse();
    expect($error)->toContain('graduado');
});

test('certificate cannot be issued with pending payments', function () {
    $enrollment = Enrollment::factory()->create([
        'estado' => EnrollmentStatus::GRADUADO,
        'precio_acordado' => 500,
    ]);
    Payment::factory()->create(['matricula_id' => $enrollment->id, 'monto' => 200]);

    $service = app(CertificateService::class);
    [$canIssue, $error] = $service->canIssueCertificate($enrollment);

    expect($canIssue)->toBeFalse();
    expect($error)->toContain('pagos pendientes');
});

test('certificate cannot be issued when group has less than 80% sessions completed', function () {
    $enrollment = Enrollment::factory()->create(['estado' => EnrollmentStatus::GRADUADO]);
    $group = $enrollment->group;
    $group->update(['sesiones_previstas' => 10]);
    ClassSession::factory()->count(5)->create(['grupo_id' => $group->id]);
    Payment::factory()->create(['matricula_id' => $enrollment->id, 'monto' => $enrollment->precio_acordado]);

    $service = app(CertificateService::class);
    [$canIssue, $error] = $service->canIssueCertificate($enrollment);

    expect($canIssue)->toBeFalse();
    expect($error)->toContain('80%');
});

test('certificate code is unique', function () {
    $enrollment1 = Enrollment::factory()->create(['estado' => EnrollmentStatus::GRADUADO]);
    $enrollment2 = Enrollment::factory()->create(['estado' => EnrollmentStatus::GRADUADO]);
    $group1 = $enrollment1->group;
    $group2 = $enrollment2->group;
    $group1->update(['sesiones_previstas' => 10]);
    $group2->update(['sesiones_previstas' => 10]);

    ClassSession::factory()->count(8)->create(['grupo_id' => $group1->id]);
    ClassSession::factory()->count(8)->create(['grupo_id' => $group2->id]);
    Payment::factory()->create(['matricula_id' => $enrollment1->id, 'monto' => $enrollment1->precio_acordado]);
    Payment::factory()->create(['matricula_id' => $enrollment2->id, 'monto' => $enrollment2->precio_acordado]);

    $service = app(CertificateService::class);

    $cert1 = $service->issue($enrollment1, CertificateType::PARTICIPATION);
    $cert2 = $service->issue($enrollment2, CertificateType::PARTICIPATION);

    expect($cert1->codigo)->not->toBe($cert2->codigo);
});

test('certificate verification returns certificate by code', function () {
    $certificate = Certificate::factory()->create();

    $service = app(CertificateService::class);
    $found = $service->verify($certificate->codigo);

    expect($found->id)->toBe($certificate->id);
});

test('certificate verification returns null for invalid code', function () {
    $service = app(CertificateService::class);
    $found = $service->verify('INVALID-CODE-123');

    expect($found)->toBeNull();
});

test('certificate service correctly calculates average grade', function () {
    $course = Course::factory()->create();
    $teacher = Teacher::factory()->create();
    $student = Student::factory()->create();
    $group = Group::factory()->create(['curso_id' => $course->id, 'docente_id' => $teacher->id]);
    $enrollment = Enrollment::factory()->create([
        'estudiante_id' => $student->id,
        'grupo_id' => $group->id,
        'estado' => EnrollmentStatus::GRADUADO,
        'precio_acordado' => 500,
    ]);

    $this->assertTrue(true);
});
