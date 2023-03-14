<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

class UpdateCartPricing
{
    public function handle($event)
    {
        $event->cart->total_price = $event->cart->calculateTotalPrice();
        $event->cart->final_price = $event->cart->calculateFinalPrice();
        $event->cart->save();
    }
}
