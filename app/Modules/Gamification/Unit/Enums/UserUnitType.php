<?php

namespace App\Modules\Gamification\Unit\Enums;

enum UserUnitType: string
{
    case EARN = 'earn';
    case SPENT = 'spent';

    public function is($type)
    {
        return $type == $this;
    }

    public function toPersian()
    {
        return match ($this) {
            self::EARN => 'کسب کرده',
            self::SPENT => 'خرج کرده',
        };
    }
}
