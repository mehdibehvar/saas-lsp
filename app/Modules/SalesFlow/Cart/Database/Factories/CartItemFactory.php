<?php

namespace App\Modules\SalesFlow\Cart\Database\Factories;

use App\Modules\SalesFlow\Cart\Entities\CartItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class CartItemFactory extends Factory
{
    protected $model = CartItem::class;

    public function definition()
    {
        return [
            'coupon_id' => null,
            'entity_type' => '',
            'entity_id' => 0,
            'price' => 0,
            'quantity' => 1,
            'final_price' => 0,
        ];
    }
}
