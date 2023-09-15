<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Entities\Coupon;

class UpdateCouponAvailableCount
{
    public function handle($event)
    {
        /* @var Coupon[] $coupons */
        $coupons = $event->payment->cart->getAllCoupons();
        foreach ($coupons as $coupon) {
            $coupon->decrementAvailableCount()->save();
        }
    }
}
