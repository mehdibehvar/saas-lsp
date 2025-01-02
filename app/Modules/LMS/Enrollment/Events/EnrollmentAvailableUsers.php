<?php

namespace App\Modules\LMS\Enrollment\Events;

use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\TargetUsers;

trait EnrollmentAvailableUsers
{
    public static function targetUsers(): TargetUsers
    {
        return parent::targetUsers()
            ->put(
                'lms_enrollments.user_id',
                new TargetUserItem(
                    'کاربر ثبت نام شده',
                    static function (self $event) {
                        return $event->enrollment->user;
                    }
                )
            )
        ;
    }
}
