<?php

namespace App\Modules\LMS\Product\Enums;

enum ProductItemGiftType: string
{
    case CoinPackage = 'coin_package';
    case CouponPackage = 'coupon_package';
    case Download = 'download';
    case Product = 'product';
}
