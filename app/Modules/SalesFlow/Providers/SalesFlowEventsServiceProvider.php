<?php

namespace App\Modules\SalesFlow\Providers;

use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Events\CartItemDeleted;
use App\Modules\SalesFlow\Cart\Listeners\UpdateCartItemsCount;
use App\Modules\SalesFlow\Cart\Listeners\UpdateCartPricing;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class SalesFlowEventsServiceProvider extends EventServiceProvider
{
    protected $listen = [
        AddedItemToCart::class => [UpdateCartPricing::class, UpdateCartItemsCount::class],
        CartItemDeleted::class => [UpdateCartPricing::class, UpdateCartItemsCount::class],
    ];
}
