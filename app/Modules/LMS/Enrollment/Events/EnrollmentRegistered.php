<?php

namespace App\Modules\LMS\Enrollment\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;

class EnrollmentRegistered extends BaseBusinessEvent
{
    public function __construct(
        public Enrollment $enrollment,
        public User       $user,
        public ?string    $ip = null,
        public bool       $isGift = false,
    ) {
    }

    public static function toPersian(): string
    {
        return 'ثبت نامی جدید';
    }

    public static function entityVarName(): string
    {
        return 'enrollment';
    }
}
