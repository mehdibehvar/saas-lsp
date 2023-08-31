<?php

namespace App\Core\Authentication\Database\Factories;

use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\Authentication\Enums\TemporaryCodeTypes;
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
