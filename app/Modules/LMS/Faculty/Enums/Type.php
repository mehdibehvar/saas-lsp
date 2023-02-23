<?php

namespace App\Modules\LMS\Faculty\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum Type: string
{
    use EnumHasPersianListTrait;

    case Teacher = 'teacher';
    case Assistant = 'assistant';
    case Mentor = 'mentor';

    public function toPersian(): string
    {
        return match($this){
            self::Teacher => 'مدرس',
            self::Assistant => 'دستیار مدرس',
            self::Mentor => 'منتور',
        };
    }
}
