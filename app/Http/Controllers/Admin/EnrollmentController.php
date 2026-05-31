<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnrollmentStoreRequest;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Student;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class EnrollmentController extends Controller
{
    public function __construct(
        private EnrollmentService $enrollmentService
    ) {}

    #[Authorize('viewAny', Enrollment::class)]
    public function index(Group $group): Response
    {
        $group->load(['course', 'teacher', 'enrollments.student']);
        $group->loadCount(['enrollments as enrolled_count' => fn ($q) => $q->where('estado', '!=', 'retirado')]);

        $availableStudents = Student::query()
            ->whereDoesntHave('enrollments', fn ($q) => $q->where('grupo_id', $group->id)->where('estado', '!=', 'retirado'))
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        return Inertia::render('admin/groups/enrollments', [
            'group' => $group,
            'availableStudents' => $availableStudents,
        ]);
    }

    #[Authorize('create', Enrollment::class)]
    public function store(EnrollmentStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $student = Student::findOrFail($validated['estudiante_id']);
        $group = Group::findOrFail($validated['grupo_id']);

        try {
            $this->enrollmentService->enroll($student, $group, (float) $validated['precio_acordado']);
        } catch (RuntimeException $e) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $e->getMessage()]);

            return redirect()->back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Estudiante matriculado exitosamente.']);

        return redirect()->back();
    }

    #[Authorize('delete', 'enrollment')]
    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->update(['estado' => 'retirado']);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Estudiante desmatriculado.']);

        return redirect()->back();
    }
}
