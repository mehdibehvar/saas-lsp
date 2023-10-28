<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaidCartAfterPaymentPaid
{
    public function handle(PaymentPaid $event)
    {
        $cart = $event->payment->cart;
        if ($cart->status->isPaid()) {
            return;
        }
        if ($event->payment->status->isUnpaid()) {
            return;
        }

        $cart->paid()->save();
        event(new CartPaid($cart, $event->user, $event->payment));
    }
}
