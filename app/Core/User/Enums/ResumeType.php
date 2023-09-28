<?php

namespace App\Core\User\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ResumeType: string
{
    use EnumHasPersianListTrait;

    case Teacher = 'teacher';
    case Mentor = 'mentor';
    case User = 'user';

    public function toPersian(): string
    {
        return match($this){
            self::Teacher => 'مدرس',
            self::Mentor => 'منتور',
            self::User => 'کاربر',
        };
    }
}
