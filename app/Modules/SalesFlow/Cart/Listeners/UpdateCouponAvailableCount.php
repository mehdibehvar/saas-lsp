<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Events\CouponApplied;
use App\Modules\SalesFlow\Cart\Events\CouponUnapplied;

class UpdateCouponAvailableCount
{
    public function handle($event)
    {
        /* @var Coupon $coupon*/
        $coupon = $event->coupon;

        if (get_class($event) == CouponApplied::class) {
            --$coupon->available_count;
        }

        if (get_class($event) == CouponUnapplied::class) {
            ++$coupon->available_count;
        }

        $coupon->save();
    }
}
