<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Models\Group;
use App\Models\Rubric;
use App\Models\Student;
use App\Models\Teacher;
use App\Policies\CoursePolicy;
use App\Policies\EnrollmentPolicy;
use App\Policies\EvaluationPolicy;
use App\Policies\GroupPolicy;
use App\Policies\RubricPolicy;
use App\Policies\StudentPolicy;
use App\Policies\TeacherPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureDefaults();
        $this->registerPolicies();
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    protected function registerPolicies(): void
    {
        Gate::policy(Course::class, CoursePolicy::class);
        Gate::policy(Group::class, GroupPolicy::class);
        Gate::policy(Student::class, StudentPolicy::class);
        Gate::policy(Enrollment::class, EnrollmentPolicy::class);
        Gate::policy(Teacher::class, TeacherPolicy::class);
        Gate::policy(Rubric::class, RubricPolicy::class);
        Gate::policy(Evaluation::class, EvaluationPolicy::class);
    }
}
