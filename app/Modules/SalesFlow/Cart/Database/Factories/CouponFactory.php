<?php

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
            'creator_id' => User::query()->inRandomOrder()->first()->getKey(),
            'label' => Coupon::newLabel(),
            'type' => $type = $this->faker->randomElement(CouponType::cases())->value,
            'value' => $type == CouponType::PERCENT ? rand(10, 100) : Faker::RialPrice(100000, 350000),
            'capacity' => $capacity = rand(1, 50),
            'available_count' => rand(0, $capacity),
            'min_cart_price' => Faker::RialPrice(1000000, 3500000),
            'expires_at' => Carbon::now()->addDays(rand(1, 365)),
        ];
    }
}
