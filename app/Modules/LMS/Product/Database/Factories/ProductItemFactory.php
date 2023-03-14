<?php

namespace App\Modules\LMS\Product\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Entities\Faculty;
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
            'product_id' => rand(0, Product::all()->count()),
            'teacher_id' => rand(0, Faculty::all()->count()),
            'type' => ProductType::cases()[rand(0, count(ProductType::cases()) - 1)],
            'title' => $this->faker->title,
            'is_demo' => rand(0, 1),
            'is_wrapper' => rand(0, 1),
            'order' => rand(0, 10000),
            'creator_id' => rand(0, User::all()->count()),
        ];
    }
}
