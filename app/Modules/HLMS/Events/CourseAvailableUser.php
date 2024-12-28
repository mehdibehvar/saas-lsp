<?php

namespace App\Modules\HLMS\Events;

use App\Core\General\Contracts\Events\TargetUsers as AvailableUsersContract;
use App\Core\General\Services\BusinessEvent\TargetUserItem;

trait CourseAvailableUser
{
    public static function targetUsers(): AvailableUsersContract
    {
        return parent::targetUsers()
            ->addTargetUserItem(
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
