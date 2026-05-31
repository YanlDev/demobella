<?php

namespace App\Services;

use App\Enums\CertificateType;
use App\Enums\EnrollmentStatus;
use App\Models\Certificate;
use App\Models\Enrollment;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CertificateService
{
    public function __construct(
        private GradeCalculator $gradeCalculator
    ) {}

    public function canIssueCertificate(Enrollment $enrollment): array
    {
        if ($enrollment->estado !== EnrollmentStatus::GRADUADO) {
            return [false, 'El estudiante debe tener estado "graduado" para emitir un certificado.'];
        }

        if (! $enrollment->isFullyPaid()) {
            return [false, 'El estudiante tiene pagos pendientes.'];
        }

        $group = $enrollment->group;
        $completedSessions = $group->classSessions()->count();
        $progress = $completedSessions / max($group->sesiones_previstas, 1);

        if ($progress < 0.8) {
            return [false, "El grupo no ha completado el 80% de las sesiones ({$completedSessions}/{$group->sesiones_previstas})."];
        }

        return [true, null];
    }

    public function issue(
        Enrollment $enrollment,
        CertificateType $tipo,
        ?string $notas = null,
        ?\DateTimeInterface $fechaVencimiento = null
    ): Certificate {
        [$canIssue, $error] = $this->canIssueCertificate($enrollment);

        if (! $canIssue) {
            throw new \RuntimeException($error);
        }

        return DB::transaction(function () use ($enrollment, $tipo, $notas, $fechaVencimiento) {
            $codigo = $this->generateUniqueCode();

            $certificate = Certificate::create([
                'matricula_id' => $enrollment->id,
                'codigo' => $codigo,
                'fecha_emision' => now()->toDateString(),
                'fecha_vencimiento' => $fechaVencimiento?->format('Y-m-d'),
                'tipo' => $tipo,
                'notas' => $notas,
            ]);

            $this->generatePdf($certificate);

            return $certificate->fresh();
        });
    }

    public function generateUniqueCode(): string
    {
        do {
            $codigo = strtoupper(Str::random(10));
        } while (Certificate::where('codigo', $codigo)->exists());

        return $codigo;
    }

    public function generatePdf(Certificate $certificate): void
    {
        $data = $this->getCertificateData($certificate);

        if (extension_loaded('gd')) {
            $qrCode = new QrCode($data['verificationUrl']);
            $writer = new PngWriter;
            $result = $writer->write($qrCode);
            $data['qrCode'] = 'data:'.$result->getMimeType().';base64,'.base64_encode($result->getString());
        } else {
            Log::warning('GD extension not loaded — QR code will not be generated in certificates.');
            $data['qrCode'] = null;
        }

        $pdf = \PDF::loadView('certificates.template', $data);

        $path = "certificates/{$certificate->codigo}.pdf";
        \Storage::disk('public')->put($path, $pdf->output());

        $certificate->update(['pdf_ruta' => $path]);
    }

    public function getCertificateData(Certificate $certificate): array
    {
        $certificate->loadMissing(['enrollment.student', 'enrollment.group.course', 'enrollment.group.teacher.user']);

        $enrollment = $certificate->enrollment;
        $student = $enrollment->student;
        $group = $enrollment->group;
        $course = $group->course;
        $teacher = $group->teacher;

        $averageGrade = $this->calculateAverageGrade($enrollment);

        return [
            'certificate' => $certificate,
            'student' => $student,
            'group' => $group,
            'course' => $course,
            'teacher' => $teacher,
            'averageGrade' => $averageGrade,
            'verificationUrl' => $certificate->getVerificationUrl(),
        ];
    }

    private function calculateAverageGrade(Enrollment $enrollment): ?float
    {
        $evaluations = $enrollment->group->evaluations;

        if ($evaluations->isEmpty()) {
            return null;
        }

        $studentId = $enrollment->estudiante_id;
        $totalWeighted = 0;
        $totalWeight = 0;

        foreach ($evaluations as $evaluation) {
            $grades = $evaluation->grades()
                ->where('estudiante_id', $studentId)
                ->get();

            if ($grades->isEmpty()) {
                continue;
            }

            $criteria = $evaluation->criteria;
            foreach ($grades as $grade) {
                $criterion = collect($criteria)->firstWhere('id', $grade->criterio_snapshot_id);
                if ($criterion) {
                    $weight = $criterion['peso'] ?? 1;
                    $totalWeighted += $grade->nota * $weight;
                    $totalWeight += $weight;
                }
            }
        }

        if ($totalWeight === 0) {
            return null;
        }

        return round($totalWeighted / $totalWeight, 2);
    }

    public function verify(string $codigo): ?Certificate
    {
        return Certificate::where('codigo', $codigo)->first();
    }
}
