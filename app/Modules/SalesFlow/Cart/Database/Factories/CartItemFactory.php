<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Cart\Database\Factories;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use Illuminate\Database\Eloquent\Factories\Factory;

class CartItemFactory extends Factory
{
    protected $model = CartItem::class;

    public function definition()
    {
        return [
            'coupon_id'   => Coupon::factory(),
            'cart_id'     => Cart::factory(),
            'entity_type' => (new Product())->getMorphClass(),
            'entity_id'   => Product::factory(),
            'price'       => 0,
            'final_price' => 0,
            'quantity'    => 1,
        ];
    }

    public function realPrice(): static
    {
        return $this
            ->afterCreating(function (CartItem $cartItem): void {
                event(new AddedItemToCart($cartItem->cart, $cartItem, $cartItem->cart->user));
            })
        ;
    }
}
