<?php

namespace App\Modules\SalesFlow\Cart\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class CartFactory extends Factory
{
    protected $model = Cart::class;

    public function definition()
    {
        return [
            'user_id' => User::query()->inRandomOrder()->first()->getKey(),
            'coupon_id' => Coupon::query()->inRandomOrder()->first()->getKey(),
            'ip' => $this->faker->ipv4,
            'status' => $this->faker->randomElement(CartStatus::cases())->value,
        ];
    }
}
