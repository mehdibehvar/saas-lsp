<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

class UpdateCartTotalPrice
{
    public function handle($event)
    {
        $event->cart->total_price = $event->cart->calculateTotalPrice();
        $event->cart->save();
    }
}
