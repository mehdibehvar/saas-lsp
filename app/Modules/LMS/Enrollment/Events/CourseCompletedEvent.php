<?php

namespace App\Modules\LMS\Enrollment\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Foundation\Events\Dispatchable;

class CourseCompletedEvent extends BaseBusinessEvent
{
    use Dispatchable;

    public function __construct(
        public Enrollment $enrollment,
        public User       $user,
    ) {
    }

    public static function toPersian(): string
    {
        return "تکمیل دوره";
    }

    public static function entityVarName(): string
    {
        return "enrollment";
    }
}
