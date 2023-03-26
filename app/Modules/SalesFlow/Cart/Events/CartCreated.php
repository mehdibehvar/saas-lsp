<?php

namespace App\Modules\SalesFlow\Cart\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;

class CartCreated extends BaseBusinessEvent
{
    public function __construct(public Cart $cart, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'ایجاد شدن سبد خرید';
    }

    public static function entityVarName(): string
    {
        return 'cart';
    }
}
