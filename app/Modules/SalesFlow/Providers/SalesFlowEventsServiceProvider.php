<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Providers;

use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Events\CartItemDeleted;
use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Cart\Events\CouponApplied;
use App\Modules\SalesFlow\Cart\Events\CouponUnapplied;
use App\Modules\SalesFlow\Cart\Listeners\EnrolledCartItemsAfterCartPaid;
use App\Modules\SalesFlow\Cart\Listeners\IncrementCartTryPayCount;
use App\Modules\SalesFlow\Cart\Listeners\RemovePaidItemAfterCartPaid;
use App\Modules\SalesFlow\Cart\Listeners\UpdateCart;
use App\Modules\SalesFlow\Cart\Listeners\UpdateCartToDraft;
use App\Modules\SalesFlow\Cart\Listeners\UpdateCartToPaid;
use App\Modules\SalesFlow\Cart\Listeners\UpdateCouponAvailableCount;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Events\GatewayResponseReceived;
use App\Modules\SalesFlow\Payment\Events\PaymentFailed;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Listeners\StoreGatewayResponses;
use App\Modules\SalesFlow\Payment\Observers\PaymentObserver;
use App\Modules\SalesFlow\Receivable\Listeners\InvoiceEventDispatcher;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class SalesFlowEventsServiceProvider extends EventServiceProvider
{
    protected $listen = [
        AddedItemToCart::class         => [UpdateCart::class],
        CartItemDeleted::class         => [UpdateCart::class],
        CouponApplied::class           => [UpdateCart::class],
        CouponUnapplied::class         => [UpdateCart::class],
        PaymentPaid::class             => [UpdateCartToPaid::class, InvoiceEventDispatcher::class],
        PaymentFailed::class           => [UpdateCartToDraft::class, IncrementCartTryPayCount::class],
        CartPaid::class                => [
            UpdateCouponAvailableCount::class,
            EnrolledCartItemsAfterCartPaid::class,
            RemovePaidItemAfterCartPaid::class
        ],
        GatewayResponseReceived::class => [StoreGatewayResponses::class],
    ];

    protected $observers = [
        Payment::class => PaymentObserver::class
    ];
}
