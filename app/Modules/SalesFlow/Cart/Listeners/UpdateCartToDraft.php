<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Payment\Events\PaymentFailed;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;

class UpdateCartToDraft
{
    /**
     * @throws CartException
     */
    public function handle(PaymentFailed $event)
    {
        $cart = $event->payment->cart;
        $cart->drafted()->save();
    }
}
