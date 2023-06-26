<?php

namespace App\Modules\SalesFlow\Cart\Events;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;

class CartItemDeleted
{
    public function __construct(public CartItem $cartItem, public Cart $cart, public User $user)
    {
    }
}
