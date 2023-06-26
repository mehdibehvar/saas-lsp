<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Entities\Cart;

class UpdateCartPricing
{
    public function handle($event)
    {
        /* @var Cart $cart*/
        $cart = $event->cart;

        $cart->total_price = $cart->calculateTotalPrice();
        $cart->final_price = $cart->calculateFinalPrice();
        $cart->save();
    }
}
