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

namespace App\Modules\LMS\Enrollment\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Foundation\Events\Dispatchable;

class CourseCompleted extends BaseBusinessEvent
{
    use Dispatchable;
    use EnrollmentAvailableUsers;

    public function __construct(
        public Enrollment $enrollment,
        public User $user,
    ) {
    }

    public static function toPersian(): string
    {
        return 'تکمیل دوره';
    }

    public static function entityVarName(): string
    {
        return 'enrollment';
    }

    public static function customVariables(): array
    {
        return array_merge(
            parent::customVariables(),
            [
                '#course.title#' => static function (self $event) {
                    return $event->enrollment->entity->title;
                },
            ]
        );
    }
}
