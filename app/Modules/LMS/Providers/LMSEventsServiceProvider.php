<?php

namespace App\Modules\LMS\Providers;

use App\Core\Quiz\Events\AnswersheetUpdated;
use App\Modules\LMS\Enrollment\Listeners\EnrollmentLogComplete;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class LMSEventsServiceProvider extends EventServiceProvider
{
    protected $listen = [
        AnswersheetUpdated::class => [EnrollmentLogComplete::class],
    ];
}
