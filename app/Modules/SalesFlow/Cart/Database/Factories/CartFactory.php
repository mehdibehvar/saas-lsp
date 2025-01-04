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

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use Illuminate\Database\Eloquent\Factories\Factory;

class CartFactory extends Factory
{
    protected $model = Cart::class;

    public function definition(): array
    {
        return [
            'user_id'   => User::factory(),
            'coupon_id' => Coupon::factory(),
            'ip'        => $this->faker->ipv4,
            'status'    => $this->faker->randomElement(CartStatus::cases())->value,
        ];
    }

    public function asDraft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CartStatus::DRAFT,
        ]);
    }

    public function asPending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CartStatus::PENDING,
        ]);
    }

    public function asProforma(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => CartType::PROFORMA,
        ]);
    }

    public function asCart(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => CartType::CART,
        ]);
    }
}
