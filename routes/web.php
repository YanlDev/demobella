<?php

use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\Public\CourseController;
use App\Http\Controllers\Public\HomeController;
use App\Models\Course;
use App\Models\Group;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', HomeController::class)->name('home');

Route::get('/cursos', [CourseController::class, 'index'])->name('courses.index');
Route::get('/cursos/{slug}', [CourseController::class, 'show'])->name('courses.show');

Route::get('/verificar-certificado', [CertificateController::class, 'verifyForm'])
    ->name('certificates.verify');
Route::get('/verificar-certificado/{codigo}', [CertificateController::class, 'verify'])
    ->name('certificates.verify.code');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $stats = [
            'students_count' => Student::count(),
            'teachers_count' => Teacher::where('activo', true)->count(),
            'groups_count' => Group::count(),
            'active_groups_count' => Group::whereIn('estado', ['inscripcion', 'en_curso'])->count(),
            'courses_count' => Course::activos()->count(),
            'recentGroups' => Group::with(['course', 'teacher.user'])
                ->withCount(['enrollments as enrolled_count' => fn ($q) => $q->where('estado', '!=', 'retirado')])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
        ];

        return Inertia::render('dashboard', ['stats' => $stats]);
    })->name('dashboard');

    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/create', [CertificateController::class, 'create'])->name('certificates.create');
    Route::post('/certificates', [CertificateController::class, 'store'])->name('certificates.store');
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');
    Route::post('/certificates/{certificate}/regenerate', [CertificateController::class, 'regenerate'])->name('certificates.regenerate');

    Route::resource('admin/students', StudentController::class)->only([
        'index', 'create', 'store', 'edit', 'update', 'destroy',
    ])->names([
        'index' => 'admin.students.index',
        'create' => 'admin.students.create',
        'store' => 'admin.students.store',
        'edit' => 'admin.students.edit',
        'update' => 'admin.students.update',
        'destroy' => 'admin.students.destroy',
    ]);

    Route::resource('admin/groups', GroupController::class)->only([
        'index', 'store', 'update', 'destroy',
    ])->names([
        'index' => 'admin.groups.index',
        'store' => 'admin.groups.store',
        'update' => 'admin.groups.update',
        'destroy' => 'admin.groups.destroy',
    ]);

    Route::resource('admin/teachers', TeacherController::class)->only([
        'index', 'store', 'update', 'destroy',
    ])->names([
        'index' => 'admin.teachers.index',
        'store' => 'admin.teachers.store',
        'update' => 'admin.teachers.update',
        'destroy' => 'admin.teachers.destroy',
    ]);

    Route::get('/admin/groups/{group}/enrollments', [EnrollmentController::class, 'index'])
        ->name('admin.groups.enrollments');
    Route::post('/admin/groups/{group}/enrollments', [EnrollmentController::class, 'store'])
        ->name('admin.groups.enrollments.store');
    Route::delete('/admin/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])
        ->name('admin.enrollments.destroy');
});

require __DIR__.'/settings.php';
