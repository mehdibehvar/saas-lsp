<?php

namespace App\Modules\SalesFlow\Providers;

use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Events\CartItemDeleted;
use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Cart\Events\CouponApplied;
use App\Modules\SalesFlow\Cart\Events\CouponUnapplied;
use App\Modules\SalesFlow\Cart\Listeners\EnrolledCartItemsAfterCartPaid;
use App\Modules\SalesFlow\Cart\Listeners\UpdateCartItemsCount;
use App\Modules\SalesFlow\Cart\Listeners\UpdateCartPricing;
use App\Modules\SalesFlow\Cart\Listeners\PaidCartAfterPaymentPaid;
use App\Modules\SalesFlow\Cart\Listeners\UpdateCouponAvailableCount;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class SalesFlowEventsServiceProvider extends EventServiceProvider
{
    protected $listen = [
        AddedItemToCart::class => [UpdateCartPricing::class, UpdateCartItemsCount::class],
        CartItemDeleted::class => [UpdateCartPricing::class, UpdateCartItemsCount::class],
        CouponApplied::class => [UpdateCouponAvailableCount::class, UpdateCartPricing::class],
        CouponUnapplied::class => [UpdateCouponAvailableCount::class, UpdateCartPricing::class],
        PaymentPaid::class => [PaidCartAfterPaymentPaid::class],
        CartPaid::class => [EnrolledCartItemsAfterCartPaid::class],
    ];
}
