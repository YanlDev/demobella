<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GroupStoreRequest;
use App\Http\Requests\GroupUpdateRequest;
use App\Models\Course;
use App\Models\Group;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Inertia\Inertia;
use Inertia\Response;

class GroupController extends Controller
{
    #[Authorize('viewAny', Group::class)]
    public function index(Request $request): Response
    {
        $search = $request->get('search', '');
        $estado = $request->get('estado', '');
        $perPage = $request->get('per_page', 10);

        $groups = Group::query()
            ->with(['course', 'teacher'])
            ->when($search, fn ($q) => $q->where('codigo', 'like', "%{$search}%"))
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->withCount(['enrollments as enrolled_count' => fn ($q) => $q->where('estado', '!=', 'retirado')])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        $courses = Course::activos()->orderBy('nombre')->get();
        $teachers = Teacher::with('user')->where('activo', true)->orderBy('especialidad')->get();

        return Inertia::render('admin/groups/index', [
            'groups' => $groups,
            'courses' => $courses,
            'teachers' => $teachers,
            'filters' => [
                'search' => $search,
                'estado' => $estado,
                'per_page' => $perPage,
            ],
        ]);
    }

    #[Authorize('create', Group::class)]
    public function store(GroupStoreRequest $request): RedirectResponse
    {
        Group::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Grupo creado exitosamente.']);

        return redirect()->route('admin.groups.index');
    }

    #[Authorize('update', 'group')]
    public function update(GroupUpdateRequest $request, Group $group): RedirectResponse
    {
        $group->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Grupo actualizado exitosamente.']);

        return redirect()->route('admin.groups.index');
    }

    #[Authorize('delete', 'group')]
    public function destroy(Group $group): RedirectResponse
    {
        if ($group->enrollments()->exists()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'No se puede eliminar un grupo con estudiantes matriculados.']);

            return redirect()->route('admin.groups.index');
        }

        $group->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Grupo eliminado exitosamente.']);

        return redirect()->route('admin.groups.index');
    }
}
