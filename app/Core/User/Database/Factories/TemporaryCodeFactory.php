<?php

namespace App\Core\User\Database\Factories;

use App\Core\Notify\Enums\NotificationChannel;
use App\Core\User\Entities\TemporaryCode;
use Illuminate\Database\Eloquent\Factories\Factory;

class TemporaryCodeFactory extends Factory
{
    protected $model = TemporaryCode::class;

    public function definition()
    {
        return [
            'user_id' => null,
            'code' => rand(10000, 99999),
            'type' => $this->faker->randomElement(NotificationChannel::cases())->value,
            'value' => $this->faker->phoneNumber,
            'expires_at' => now()->addMinutes(5),
        ];
    }
}
