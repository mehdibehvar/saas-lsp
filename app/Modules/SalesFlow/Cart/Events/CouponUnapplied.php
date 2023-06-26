<?php

namespace App\Modules\SalesFlow\Cart\Events;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;

class CouponUnapplied
{
    public function __construct(public Coupon $coupon, public Cart $cart, public User $user)
    {
    }
}
