<?php

namespace App\Core\BPMS\Enums;

enum SuccessProbability: int
{
    case VeryLow = 1;
    case Low = 2;
    case Middle = 3;
    case High = 4;
    case VeryHigh = 5;

    public function toPersian()
    {
        return match ($this) {
            self::VeryLow => 'خیلی کم',
            self::Low => 'کم',
            self::Middle => 'متوسط',
            self::High => 'زیاد',
            self::VeryHigh => 'خیلی زیاد',
        };
    }

    public function toImage()
    {
        return match ($this) {
            self::VeryLow => asset('img/face/angry.svg'),
            self::Low => asset('img/face/frown-slight.svg'),
            self::Middle => asset('img/face/meh.svg'),
            self::High => asset('img/face/smile.svg'),
            self::VeryHigh => asset('img/face/hearts.svg'),
        };
    }
}
