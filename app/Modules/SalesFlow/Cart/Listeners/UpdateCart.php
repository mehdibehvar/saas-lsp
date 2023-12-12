<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;

class UpdateCart
{
    public function handle($event)
    {
        /** @var Cart $cart */
        $cart = $event->cart;
        $itemCount = $cart->items->count();
        if ($itemCount <= 0) {
            $cart->delete();

            return;
        }

        /** @var CartItem $item */
        foreach ($cart->items as $item) {
            $item->final_price = $item->calculateFinalPrice();
            $item->save();
        }

        $cart->items_count = $itemCount;
        $cart->total_price = $cart->calculateTotalPrice();
        $cart->final_price = $cart->calculateFinalPrice();
        $cart->save();
    }
}
