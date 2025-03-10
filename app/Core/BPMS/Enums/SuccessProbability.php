<?php

namespace App\Core\BPMS\Enums;

use Illuminate\Support\Facades\Vite;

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
            self::VeryLow => 'به هیچ وجه',
            self::Low => 'فکر نمی کنم',
            self::Middle => 'احتمالش هست',
            self::High => 'نسبتاٌ زیاد',
            self::VeryHigh => 'خیلی زیاد',
        };
    }

    public function toClass()
    {
        return match ($this) {
            self::VeryLow => 'danger-70',
            self::Low => 'warning-70',
            self::Middle => 'secondary-70',
            self::High => 'primary-70',
            self::VeryHigh => 'success-70',
        };
    }

    public function toImage()
    {
        return match ($this) {
            self::VeryLow => Vite::asset('resources/assets/img/defaults/face/angry.svg'),
            self::Low => Vite::asset('resources/assets/img/defaults/face/bad.svg'),
            self::Middle => Vite::asset('resources/assets/img/defaults/face/meh.svg'),
            self::High => Vite::asset('resources/assets/img/defaults/face/smile.svg'),
            self::VeryHigh => Vite::asset('resources/assets/img/defaults/face/hearts.svg'),
        };
    }
}
