<?php

namespace App\Modules\HLMS\Providers;

use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Entities\Section;
use App\Modules\HLMS\Policies\CoursePolicy;
use App\Modules\HLMS\Policies\LessonPolicy;
use App\Modules\HLMS\Policies\ModulePolicy;
use App\Modules\HLMS\Policies\SectionPolicy;
use App\Modules\HLMS\Policies\EnrollmentPolicy;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class PoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Course::class => CoursePolicy::class,
        Module::class => ModulePolicy::class,
        Lesson::class => LessonPolicy::class,
        Section::class => SectionPolicy::class,
        Enrollment::class => EnrollmentPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
