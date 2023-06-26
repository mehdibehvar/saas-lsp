<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Entities\Cart;

class UpdateCartItemsCount
{
    public function handle($event)
    {
        /* @var Cart $cart*/
        $cart = $event->cart;

        $cart->items_count = $cart->items->count();
        $cart->save();
    }
}
