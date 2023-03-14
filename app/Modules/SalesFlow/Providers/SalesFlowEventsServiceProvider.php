<?php

namespace App\Modules\SalesFlow\Providers;

use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Listeners\UpdateCartFinalPrice;
use App\Modules\SalesFlow\Cart\Listeners\UpdateCartTotalPrice;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class SalesFlowEventsServiceProvider extends EventServiceProvider
{
    protected $listen = [
        AddedItemToCart::class => [UpdateCartTotalPrice::class, UpdateCartFinalPrice::class],
    ];
}
