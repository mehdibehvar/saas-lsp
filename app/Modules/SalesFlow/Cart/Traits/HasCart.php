<?php

namespace App\Modules\SalesFlow\Cart\Traits;

use App\Modules\SalesFlow\Cart\Entities\Cart;

/**
 * @property-read Cart[] $carts
 */
trait HasCart
{
    public function carts()
    {
        return $this->hasMany(Cart::class, 'user_id');
    }
}
