<?php

namespace App\Core\CustomStatus\Enums;

enum CustomStatusEntity: string
{
    case ShopOrders = 'shop_orders';

    public function toPersian()
    {
        return match ($this) {
            self::ShopOrders => 'سفارشات فروشگاه',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (self::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
