<?php

namespace App\Modules\SalesFlow\Cart\Services\CartBuilder;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;

class CartBuilderResponse
{
    public function __construct(
        private readonly Cart $cart,
        private readonly CartItem $cartItem,
    ) {
    }

    public function getCartItem(): CartItem
    {
        return $this->cartItem;
    }

    public function getCart(): Cart
    {
        return $this->cart;
    }
}
