<?php

namespace App\Modules\SalesFlow\Payment\Database\Factories;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition()
    {
        return [
            'cart_id' => Cart::factory(),
            'gateway_id' => Gateway::factory(),
            'amount' => $this->faker->numberBetween(100000, 99999999),
            'ip' => $this->faker->ipv4,
        ];
    }
}
