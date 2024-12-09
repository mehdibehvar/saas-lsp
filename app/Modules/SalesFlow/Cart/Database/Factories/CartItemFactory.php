<?php

namespace App\Modules\SalesFlow\Cart\Database\Factories;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class CartItemFactory extends Factory
{
    protected $model = CartItem::class;

    public function definition()
    {
        return [
            'coupon_id' => null,
            'entity_type' => (new Product())->getMorphClass(),
            'entity_id' => Product::factory(),
            'price' => 0,
            'final_price' => 0,
            'quantity' => 1,
        ];
    }
}
