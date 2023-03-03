<?php

namespace App\Modules\SalesFlow\Providers;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Policies\CartPolicy;
use App\Modules\SalesFlow\Cart\Policies\CouponPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class SalesFlowPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Cart::class => CartPolicy::class,
        Coupon::class => CouponPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
