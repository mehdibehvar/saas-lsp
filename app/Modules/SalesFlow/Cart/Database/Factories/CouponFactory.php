<?php

namespace App\Modules\SalesFlow\Cart\Database\Factories;

use App\Core\General\Utilities\Faker;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Illuminate\Database\Eloquent\Factories\Factory;

class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition()
    {
        return [
            'creator_id' => User::query()->inRandomOrder()->first()->getKey(),
            'label' => Coupon::newLabel(),
            'type' => $type = CouponType::cases()[rand(0, 1)],
            'value' => $type == CouponType::PERCENT ? rand(10, 100) : Faker::RialPrice(100000, 350000),
            'capacity' => rand(1, 550),
            'available_count' => rand(0, 1),
            'min_cart_price' => Faker::RialPrice(1000000, 3500000),
        ];
    }
}
