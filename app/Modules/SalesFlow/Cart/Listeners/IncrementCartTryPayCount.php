<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Entities\Cart;

class IncrementCartTryPayCount
{
    public function handle($event)
    {
        /** @var Cart $cart */
        $cart = $event->payment->cart;
        $cart->try_pay_count++;
        $cart->save();
    }
}
