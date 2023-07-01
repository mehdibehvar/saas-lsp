<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;

class UpdateCartPricing
{
    public function handle($event)
    {
        /* @var Cart $cart */
        $cart = $event->cart;

        /* @var CartItem $item */
        foreach ($cart->items as $item) {
            $item->final_price = $item->calculateFinalPrice();
            $item->save();
        }

        $cart->total_price = $cart->calculateTotalPrice();
        $cart->final_price = $cart->calculateFinalPrice();
        $cart->save();
    }
}
