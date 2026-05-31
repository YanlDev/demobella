<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentStoreRequest;
use App\Http\Requests\StudentUpdateRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    #[Authorize('viewAny', Student::class)]
    public function index(Request $request): Response
    {
        $search = $request->get('search', '');
        $perPage = $request->get('per_page', 10);

        $students = Student::query()
            ->when($search, fn ($q) => $q->search($search))
            ->withCount('enrollments')
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate($perPage)
            ->withQueryString();

        return Inertia::render('admin/students/index', [
            'students' => $students,
            'filters' => [
                'search' => $search,
                'per_page' => $perPage,
            ],
        ]);
    }

    #[Authorize('create', Student::class)]
    public function create(): Response
    {
        return Inertia::render('admin/students/create', []);
    }

    #[Authorize('create', Student::class)]
    public function store(StudentStoreRequest $request): RedirectResponse
    {
        Student::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Estudiante creado exitosamente.']);

        return redirect()->route('admin.students.index');
    }

    #[Authorize('update', 'student')]
    public function edit(Student $student): Response
    {
        return Inertia::render('admin/students/edit', [
            'student' => $student,
        ]);
    }

    #[Authorize('update', 'student')]
    public function update(StudentUpdateRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Estudiante actualizado exitosamente.']);

        return redirect()->route('admin.students.index');
    }

    #[Authorize('delete', 'student')]
    public function destroy(Student $student): RedirectResponse
    {
        if ($student->enrollments()->where('estado', '!=', 'retirado')->exists()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'No se puede eliminar un estudiante con matriculas activas. Primero retira al estudiante de todos los grupos.']);

            return redirect()->route('admin.students.index');
        }

        $student->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Estudiante eliminado exitosamente.']);

        return redirect()->route('admin.students.index');
    }
}
