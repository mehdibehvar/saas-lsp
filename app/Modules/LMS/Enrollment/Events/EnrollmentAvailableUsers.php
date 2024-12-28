<?php

namespace App\Modules\LMS\Enrollment\Events;

use App\Core\General\Contracts\Events\TargetUsers as AvailableUsersContract;
use App\Core\General\Services\BusinessEvent\TargetUserItem;

trait EnrollmentAvailableUsers
{
    public static function targetUsers(): AvailableUsersContract
    {
        return parent::targetUsers()
            ->addTargetUserItem(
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
