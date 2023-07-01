<?php

namespace App\Modules\LMS\Enrollment\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum EnrollmentType: int
{
    use EnumHasPersianListTrait;

    case Product = 1;
    case Chapter = 2;
    case Session = 3;
    case HlmsCourse = 4;

    public function toPersian(): string
    {
        return match ($this) {
            self::Product => 'محصول',
            self::Chapter => 'سرفصل',
            self::Session => 'جلسه',
            self::HlmsCourse => 'دوره آموزشی هاروارد',
        };
    }
}
