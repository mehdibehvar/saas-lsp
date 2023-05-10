<?php

namespace App\Modules\LMS\Enrollment\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Modules\LMS\Enrollment\Entities\Enrollment;

class EnrollmentRegistered extends BaseBusinessEvent
{
    public function __construct(public Enrollment $enrollment, public string $ip)
    {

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
