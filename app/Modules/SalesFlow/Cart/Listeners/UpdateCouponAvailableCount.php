<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Utilities\CouponUtility;

class UpdateCouponAvailableCount
{
    public function handle($event)
    {
        /** @var Coupon $coupon */
        foreach (CouponUtility::getAllCartCoupons($event->cart) as $coupon) {
            $coupon->decrementAvailableCount()->save();
        }
    }
}
