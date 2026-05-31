<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Inertia\Inertia;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::visiblesEnWeb()
            ->withCount('modules', 'groups')
            ->orderBy('nombre')
            ->get();

        return Inertia::render('public/courses', [
            'courses' => $courses,
        ]);
    }

    public function show(string $slug)
    {
        $course = Course::visiblesEnWeb()
            ->where('slug', $slug)
            ->with(['modules' => function ($query) {
                $query->orderBy('orden');
            }, 'groups' => function ($query) {
                $query->whereIn('estado', ['inscripcion', 'en_curso'])->limit(5);
            }, 'groups.teacher'])
            ->firstOrFail();

        $course->loadCount(['groups' => function ($query) {
            $query->whereIn('estado', ['inscripcion', 'en_curso']);
        }]);

        return Inertia::render('public/course-detail', [
            'course' => $course,
        ]);
    }
}
