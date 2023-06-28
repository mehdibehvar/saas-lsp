<?php

namespace App\Modules\SalesFlow\Providers;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Policies\CartItemPolicy;
use App\Modules\SalesFlow\Cart\Policies\CartPolicy;
use App\Modules\SalesFlow\Cart\Policies\CouponPolicy;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Policies\GatewayPolicies;
use App\Modules\SalesFlow\Payment\Policies\PaymentPolicies;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class SalesFlowPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Cart::class => CartPolicy::class,
        CartItem::class => CartItemPolicy::class,
        Coupon::class => CouponPolicy::class,
        Gateway::class => GatewayPolicies::class,
        Payment::class => PaymentPolicies::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
