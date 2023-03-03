<?php

namespace App\Modules\SalesFlow\Cart\Database\Factories;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class CartItemFactory extends Factory
{
    protected $model = CartItem::class;

    public function definition()
    {
        $cart = Cart::query()->inRandomOrder()->first();
        $coupon = $cart->coupon;
        $entity = Product::query()->inRandomOrder()->first();

        return [
            'cart_id' => $cart->getKey(),
            'coupon_id' => $coupon->id ?? null,
            'entity_type' => Product::class,
            'entity_id' => $entity->getKey(),
            'price' => $entity->price,
            'final_price' => CartItem::calculateFinalPrice($entity->price, $coupon),
            'quantity' => rand(1, 5),
        ];
    }
}
