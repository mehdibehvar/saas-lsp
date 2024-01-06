<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;

class UpdateCartToPaid
{
    /**
     * @throws CartException
     */
    public function handle(PaymentPaid $event)
    {
        $cart = $event->payment->cart;
        $cart->paid()->save();
        event(new CartPaid($cart, $event->user, $event->payment));
    }
}
