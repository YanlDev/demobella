<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeacherStoreRequest;
use App\Http\Requests\TeacherUpdateRequest;
use App\Models\Group;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Inertia\Inertia;
use Inertia\Response;

class TeacherController extends Controller
{
    #[Authorize('viewAny', Teacher::class)]
    public function index(Request $request): Response
    {
        $search = $request->get('search', '');
        $activo = $request->get('activo', '');
        $perPage = $request->get('per_page', 10);

        $teachers = Teacher::query()
            ->with('user')
            ->select('docentes.*')
            ->selectSub(
                Group::selectRaw('count(*)')
                    ->whereColumn('docente_id', 'docentes.id'),
                'groups_count'
            )
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhere('especialidad', 'like', "%{$search}%");
            })
            ->when($activo !== '', fn ($q) => $q->where('activo', $activo === 'true'))
            ->orderBy('especialidad')
            ->paginate($perPage)
            ->withQueryString();

        $users = User::whereDoesntHave('teacher')->orderBy('name')->get();

        return Inertia::render('admin/teachers/index', [
            'teachers' => $teachers,
            'users' => $users,
            'filters' => [
                'search' => $search,
                'activo' => $activo,
                'per_page' => $perPage,
            ],
        ]);
    }

    #[Authorize('create', Teacher::class)]
    public function store(TeacherStoreRequest $request): RedirectResponse
    {
        Teacher::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Docente creado exitosamente.']);

        return redirect()->route('admin.teachers.index');
    }

    #[Authorize('update', 'teacher')]
    public function update(TeacherUpdateRequest $request, Teacher $teacher): RedirectResponse
    {
        $teacher->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Docente actualizado exitosamente.']);

        return redirect()->route('admin.teachers.index');
    }

    #[Authorize('delete', 'teacher')]
    public function destroy(Teacher $teacher): RedirectResponse
    {
        if ($teacher->groups()->exists()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'No se puede eliminar un docente con grupos asignados.']);

            return redirect()->route('admin.teachers.index');
        }

        if ($teacher->attendances()->exists()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'No se puede eliminar un docente con asistencia registrada.']);

            return redirect()->route('admin.teachers.index');
        }

        $teacher->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Docente eliminado exitosamente.']);

        return redirect()->route('admin.teachers.index');
    }
}
