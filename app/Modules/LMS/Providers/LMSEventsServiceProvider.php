<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Providers;

use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use App\Core\Quiz\Events\AnswersheetUpdated;
use App\Modules\LMS\Enrollment\Listeners\EnrollmentLogComplete;
use App\Modules\LMS\Enrollment\Listeners\HandleCartAfterEnrollmentRegistration;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class LMSEventsServiceProvider extends EventServiceProvider
{
    protected $listen = [
        EnrollmentRegistered::class => [
            HandleCartAfterEnrollmentRegistration::class,
        ],
        AnswersheetUpdated::class => [
            EnrollmentLogComplete::class,
        ],
    ];
}
