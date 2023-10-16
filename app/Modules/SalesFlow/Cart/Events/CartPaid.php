<?php

namespace App\Modules\SalesFlow\Cart\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Entities\Payment;

class CartPaid extends BaseBusinessEvent
{
    public function __construct(public Cart $cart, public User $user, public Payment $payment)
    {
    }

    public static function toPersian(): string
    {
        return 'پرداخت موفق سبد';
    }

    public static function entityVarName(): string
    {
        return 'cart';
    }
}
