<?php

namespace App\Modules\Gamification\Unit\Enums;

enum Convertees: string
{
    case CASH = 'cash';
    case COUPON = 'coupon';
    case LMS_PRODUCT ='lms_product';

    public function toPersian(): string
    {
        return match ($this) {
            self::CASH => 'پول نقد',
            self::COUPON => 'کد تخفیف',
            self::LMS_PRODUCT => 'دوره آموزشی',
        };
    }
}
