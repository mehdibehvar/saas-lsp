<?php

namespace App\Modules\LMS\Providers;

use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use App\Modules\LMS\Enrollment\Listeners\HandleCartAfterEnrollmentRegistration;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class LMSEventsServiceProvider extends EventServiceProvider
{
    protected $listen = [
        EnrollmentRegistered::class => [HandleCartAfterEnrollmentRegistration::class],
    ];
}
