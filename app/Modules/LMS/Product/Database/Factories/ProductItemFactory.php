<?php

namespace App\Modules\LMS\Product\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductType;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductItemFactory extends Factory
{

    protected $model = ProductItem::class;

    public function definition()
    {
        return [
            'product_id' => Product::inRandomOrder()->id,
            'teacher_id' => '{}',
            'type' => ProductType::cases()[rand(0, count(ProductType::cases()) - 1)],
            'title' => $this->faker->title,
            'is_demo' => rand(0, 1),
            'is_wrapper' => rand(0, 1),
            'order' => rand(0, 10000),
            'creator_id' => User::inRandomOrder()->id,
        ];
    }
}
