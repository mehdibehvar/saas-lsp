<?php

namespace App\Modules\SalesFlow\Payment\Database\Factories;

use App\Modules\SalesFlow\Payment\Entities\Gateway;
use Illuminate\Database\Eloquent\Factories\Factory;

class GatewayFactory extends Factory
{
    protected $model = Gateway::class;

    public function definition()
    {
        return [
            'driver' => $driver = array_rand(config('payment.drivers')),
            'name_en' => $driver,
            'auth_info' => "[]",
        ];
    }
}
