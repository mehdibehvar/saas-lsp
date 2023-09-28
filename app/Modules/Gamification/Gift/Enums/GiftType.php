<?php

namespace App\Modules\Gamification\Gift\Enums;

enum GiftType: string
{
    case PRODUCT = 'product';
    case PRODUCT_ITEM = 'product_item';
    case PRODUCT_CHAPTER = 'product_chapter';
    case COUPON = 'coupon';
    case CASH = 'cash';
    case PHYSICAL = 'physical';
    case CONSULT = 'consult';

    public function is($type)
    {
        return $this == $type;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::PRODUCT => 'محصول',
            self::PRODUCT_ITEM => 'آیتم محصول',
            self::PRODUCT_CHAPTER => 'فصل محصول',
            self::COUPON => 'کوپن',
            self::CASH => 'پول نقد',
            self::PHYSICAL => 'فیزیکی',
            self::CONSULT => 'مشاوره',
        };
    }

    public function toIcon(): string
    {
        return match ($this) {
            self::PRODUCT => 'si-box-2-r',
            self::PRODUCT_ITEM => 'si-box-r',
            self::PRODUCT_CHAPTER => 'si-cut-r',
            self::COUPON => 'si-procent-circle-r',
            self::CASH => 'si-cash-r',
            self::PHYSICAL => 'si-atom-r',
            self::CONSULT => 'si-bulb-r',
        };
    }
}
