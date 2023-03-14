<?php

namespace App\Modules\SalesFlow\Cart\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;

class AddedItemToCart extends BaseBusinessEvent
{
    public function __construct(public Cart $cart, public CartItem $item)
    {
    }

    public static function toPersian(): string
    {
        return 'افزوده شدن آیتم به سبد خرید';
    }

    public static function entityVarName(): string
    {
        return 'item';
    }
}
