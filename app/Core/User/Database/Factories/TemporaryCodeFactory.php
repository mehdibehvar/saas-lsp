<?php

namespace App\Core\User\Database\Factories;

use App\Core\User\Entities\TemporaryCode;
use App\Core\User\Enums\TemporaryCodeTypes;
use Illuminate\Database\Eloquent\Factories\Factory;

class TemporaryCodeFactory extends Factory
{
    protected $model = TemporaryCode::class;

    public function definition()
    {
        return [
            'user_id' => null,
            'code' => rand(10000, 99999),
            'type' => $this->faker->randomElement(TemporaryCodeTypes::cases())->value,
            'value' => $this->faker->phoneNumber,
            'expires_at' => now()->addMinutes(5),
        ];
    }
}
