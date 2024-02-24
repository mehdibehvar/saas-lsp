<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Utilities\CartItemPriceUtility;
use App\Modules\SalesFlow\Cart\Utilities\CartPriceUtility;

class UpdateCart
{
    public function handle($event)
    {
        /** @var Cart $cart */
        $cart = $event->cart;
        $items = $cart->items()->get();
        if (count($items) <= 0) {
            $cart->delete();

            return;
        }

        /** @var CartItem $item */
        foreach ($items as $item) {
            $item->final_price = CartItemPriceUtility::calculateFinalPrice(
                $item->price,
                $item->cart,
                $item->coupon
            );
            $item->save();
        }

        $cart->items_count = count($items);
        $cart->total_price = CartPriceUtility::calculateTotalPrice($cart);
        $cart->final_price = CartPriceUtility::calculateFinalPrice($cart);
        $cart->save();
    }
}
