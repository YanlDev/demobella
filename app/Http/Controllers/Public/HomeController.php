<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function __invoke()
    {
        $featuredCourses = Course::visiblesEnWeb()
            ->withCount('modules', 'groups')
            ->limit(6)
            ->get();

        return Inertia::render('public/home', [
            'featuredCourses' => $featuredCourses,
        ]);
    }
}
