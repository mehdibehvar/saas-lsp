<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaidCartPaymentPaid
{
    public function handle(PaymentPaid $event)
    {
        $cart = $event->payment->cart;
        if ($cart->status->isPaid() || $event->payment->status->isUnpaid()) {
            return;
        }

        DB::beginTransaction();
        try {
            $cart->paid()->save();
            event(new CartPaid($cart, $event->user));
        }catch (Exception $e) {
            DB::rollBack();
            Log::error('error on UpdateCartStatusPaid: '.$e->getMessage(), $e->getTrace());

            return;
        }
        DB::commit();
    }
}
