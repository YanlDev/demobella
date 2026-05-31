<?php

namespace App\Http\Controllers;

use App\Enums\CertificateType;
use App\Http\Requests\StoreCertificateRequest;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Services\CertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CertificateController extends Controller
{
    public function __construct(
        private CertificateService $certificateService
    ) {}

    public function index(): Response
    {
        Gate::authorize('viewAny', Certificate::class);

        $certificates = Certificate::with('enrollment.student', 'enrollment.group.course')
            ->latest()
            ->paginate(20);

        return Inertia::render('admin/certificates/index', [
            'certificates' => $certificates,
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Certificate::class);

        $availableEnrollments = Enrollment::with(['student', 'group.course', 'group.classSessions', 'payments'])
            ->where('estado', 'graduado')
            ->get()
            ->filter(fn ($e) => $this->certificateService->canIssueCertificate($e)[0])
            ->values();

        return Inertia::render('admin/certificates/create', [
            'enrollments' => $availableEnrollments,
            'certificateTypes' => CertificateType::cases(),
        ]);
    }

    public function store(StoreCertificateRequest $request): RedirectResponse
    {
        Gate::authorize('create', Certificate::class);

        $validated = $request->validated();
        $enrollment = Enrollment::findOrFail($validated['matricula_id']);

        try {
            $certificate = $this->certificateService->issue(
                $enrollment,
                CertificateType::from($validated['tipo']),
                $validated['notas'] ?? null,
                isset($validated['fecha_vencimiento']) ? new \DateTime($validated['fecha_vencimiento']) : null
            );

            return redirect()->route('certificates.index')
                ->with('success', "Certificado {$certificate->codigo} emitido exitosamente.");
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show(Certificate $certificate): Response
    {
        Gate::authorize('view', $certificate);

        $certificate->load('enrollment.student', 'enrollment.group.course', 'enrollment.group.teacher');

        return Inertia::render('admin/certificates/show', [
            'certificate' => $certificate,
        ]);
    }

    public function download(Certificate $certificate): BinaryFileResponse
    {
        Gate::authorize('download', $certificate);

        if (! $certificate->pdf_ruta) {
            $this->certificateService->generatePdf($certificate);
        }

        $path = storage_path("app/public/{$certificate->pdf_ruta}");

        if (! file_exists($path)) {
            abort(404, 'Archivo PDF no encontrado.');
        }

        return response()->download($path, "certificado-{$certificate->codigo}.pdf", [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function verify(string $codigo): Response
    {
        $certificate = $this->certificateService->verify($codigo);

        return Inertia::render('public/certificates/verify-result', [
            'certificate' => $certificate,
            'codigo' => $codigo,
        ]);
    }

    public function verifyForm(): Response
    {
        return Inertia::render('public/certificates/verify', []);
    }

    public function regenerate(Certificate $certificate): RedirectResponse
    {
        Gate::authorize('regenerate', $certificate);

        $this->certificateService->generatePdf($certificate);

        return redirect()->back()->with('success', 'PDF regenerado exitosamente.');
    }
}
