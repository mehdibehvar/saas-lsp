<?php

namespace App\Modules\Support\Enums;

enum TopicSection: int
{
    case TICKETING = 1;
    case COMMUNITY = 2;
    case EXPERIENCE = 3;

    public function toPersian()
    {
        return match ($this) {
            self::TICKETING => 'تیکت ها',
            self::COMMUNITY => 'انجمن',
            self::EXPERIENCE => 'تجربه',
        };
    }
}
