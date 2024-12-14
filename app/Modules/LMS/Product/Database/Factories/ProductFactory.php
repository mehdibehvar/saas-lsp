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

use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        $fakerFa     = \Faker\Factory::create('fa_IR');
        $ageRange    = ['all', 'kids', 'adult'];
        $supportType = ['no-support', 'forum', 'ticketing', 'ticketing-and-forum'];

        return [
            'type'                 => $this->faker->randomElement(ProductType::cases())->value,
            'age_range'            => $ageRange[\count($ageRange) - 1],
            'support_type'         => $supportType[\count($supportType) - 1],
            'slug'                 => $this->faker->slug,
            'title'                => $fakerFa->realText(random_int(25, 75)),
            'stream_service'       => $this->faker->name,
            'stream_id'            => $this->faker->randomNumber(1, 20),
            'starts_at'            => $this->faker->dateTime,
            'category_id'          => Term::factory()->asCategory(),
            'pre_reqs'             => '{}',
            'tags'                 => '{}',
            'estimated_time'       => random_int(1000, 9000),
            'price'                => $this->faker->numberBetween(100000, 99999999),
            'max_discount_percent' => $this->faker->numberBetween(1, 100),
            'status'               => $this->faker->randomElement(ProductStatus::cases())->value,
            'is_on_sale'           => random_int(0, 1),
            'creator_id'           => User::factory(),
        ];
    }
}
