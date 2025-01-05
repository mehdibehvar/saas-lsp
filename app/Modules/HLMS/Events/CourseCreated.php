<?php

namespace App\Modules\HLMS\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course;

class CourseCreated extends BaseBusinessEvent
{
    use CourseAvailableUser;

    public function __construct(
        public Course $course,
        public User   $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'ایجاد دوره HLMS جدید';
    }

    public static function entityVarName(): string
    {
        return 'course';
    }
}
