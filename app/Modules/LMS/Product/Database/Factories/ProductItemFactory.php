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

namespace App\Modules\LMS\Product\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductType;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductItemFactory extends Factory
{
    protected $model = ProductItem::class;

    public function definition()
    {
        return [
            'product_id' => Product::factory(),
            'type' => $this->faker->randomElement(ProductType::cases())->value,
            'title' => $this->faker->sentence(4),
            'is_demo' => rand(0, 1),
            'is_wrapper' => rand(0, 1),
            'order' => rand(0, 10000),
            'creator_id' => rand(0, User::all()->count()),
            'published_at' => now(),
        ];
    }

    public function chapter(): self
    {
        return $this->state(function () {
            return [
                'type' => ProductItemType::Chapter
            ];
        });
    }
    public function video(): self
    {
        return $this->state(function () {
            return [
                'type' => ProductItemType::Video
            ];
        });
    }
}
