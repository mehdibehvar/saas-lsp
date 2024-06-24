<?php

namespace App\Modules\SalesFlow\Payment\Database\Factories;

use App\Modules\SalesFlow\Payment\Entities\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition()
    {
        return [
            'cart_id' => 0,
            'gateway_id' => 0,
            'amount' => 0,
            'ip' => $this->faker->ipv4,
        ];
    }
}
