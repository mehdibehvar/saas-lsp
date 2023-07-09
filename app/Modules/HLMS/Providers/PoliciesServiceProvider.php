<?php

namespace App\Modules\HLMS\Providers;

use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Entities\Section;
use App\Modules\HLMS\Policies\CoursePolicies;
use App\Modules\HLMS\Policies\LessonPolicies;
use App\Modules\HLMS\Policies\ModulePolicies;
use App\Modules\HLMS\Policies\SectionPolicies;
use App\Modules\HLMS\Policies\EnrollmentPolicies;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class PoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Course::class => CoursePolicies::class,
        Module::class => ModulePolicies::class,
        Lesson::class => LessonPolicies::class,
        Section::class => SectionPolicies::class,
        Enrollment::class => EnrollmentPolicies::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
