<?php

namespace App\Modules\HLMS\Events;

use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\TargetUsers;

trait CourseAvailableUser
{
    public static function targetUsers(): TargetUsers
    {
        return parent::targetUsers()
            ->put(
                'hlms_courses.created_by',
                new TargetUserItem(
                    'ایجاد کننده دوره',
                    static function (self $event) {
                        return $event->course->creator;
                    }
                )
            )
        ;
    }
}
