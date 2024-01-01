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

use App\Core\General\Utilities\Faker;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition()
    {
        return [
            'creator_id'      => User::query()->inRandomOrder()->first()->getKey(),
            'label'           => Coupon::newLabel(),
            'type'            => $type = $this->faker->randomElement(CouponType::cases())->value,
            'value'           => CouponType::PERCENT === $type ? random_int(10, 100) : Faker::rialPrice(100000, 350000),
            'capacity'        => $capacity = random_int(1, 50),
            'available_count' => random_int(0, $capacity),
            'min_cart_price'  => Faker::rialPrice(1000000, 3500000),
            'expires_at'      => Carbon::now()->addDays(random_int(1, 365)),
        ];
    }
}
