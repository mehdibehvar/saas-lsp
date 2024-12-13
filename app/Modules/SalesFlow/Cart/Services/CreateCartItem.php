<?php

namespace App\Modules\SalesFlow\Cart\Services;

use App\Modules\SalesFlow\Cart\DTOs\CartItemDTO;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Utilities\CartItemPriceUtility;

class CreateCartItem
{
    public function execute(CartItemDTO $data): CartItem
    {
        $cartItem = new CartItem;
        $cartItem->cart()->associate($data->cart);
        $cartItem->entity()->associate($data->entity);

        $cartItem->quantity = $data->quantity;
        $price = CartItemPriceUtility::getPriceEntity($data->entity);
        $cartItem->price = $price * $data->quantity;
        $cartItem->final_price = CartItemPriceUtility::calculateFinalPrice($cartItem->price, $data->cart);
        $cartItem->save();

        event(new AddedItemToCart($data->cart, $cartItem, $data->cart->user));

        return $cartItem;
    }
}
