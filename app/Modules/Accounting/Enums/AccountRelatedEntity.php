<?php

namespace App\Modules\Accounting\Enums;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;

enum AccountRelatedEntity: string
{
    case User = 'users';
    case LmsProduct = 'lms_products';
    case ShopProduct = 'shop_products';

    public function toPersian()
    {
        return match ($this) {
            self::User => 'کاربران سایت',
            self::LmsProduct => 'دوره‌های آموزشی',
            self::ShopProduct => 'محصولات فروشگاه',
        };
    }

    public function isUser()
    {
        return $this == self::User;
    }

    public function isLmsProduct()
    {
        return $this == self::LmsProduct;
    }

    public function isShopProduct()
    {
        return $this == self::ShopProduct;
    }

    public function getEntities()
    {
        return match ($this) {
            self::User => User::query()->pluck('display_name', 'id')->toArray(),
            self::LmsProduct => Product::query()->pluck('title', 'id')->toArray(),
            self::ShopProduct => [],
        };
    }
}
