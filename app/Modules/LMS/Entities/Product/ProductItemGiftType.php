<?php

namespace App\Modules\Product\Models\Product;

use App\Core\Enum;

/**
 * @method static static COIN_PACKAGE()
 * @method static static COUPON_PACKAGE()
 * @method static static DOWNLOAD()
 * @method static static PRODUCT()
 * */
class ProductItemGiftType extends Enum
{
    private const COIN_PACKAGE = 'coin_package';
    private const COUPON_PACKAGE = 'coupon_package';
    private const DOWNLOAD = 'download';
    private const PRODUCT = 'product';
}