<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

class UpdateCartFinalPrice
{
    public function handle($event)
    {
        $event->cart->final_price = $event->cart->calculateFinalPrice();
        $event->cart->save();
    }
}
