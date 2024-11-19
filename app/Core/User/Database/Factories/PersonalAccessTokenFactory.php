<?php

namespace App\Core\User\Database\Factories;

use App\Core\User\Entities\PersonalAccessToken;
use Illuminate\Database\Eloquent\Factories\Factory;

class PersonalAccessTokenFactory extends Factory
{
    protected $model = PersonalAccessToken::class;

    public function definition(): array
    {
        return [
            'name' => 'auth',
            'token' => $this->faker->uuid,
            'abilities' => ['*'],
            'user_agent' => $this->faker->userAgent(),
            'fingerprint' => $this->faker->uuid,
            'ip' => $this->faker->ipv4(),
        ];
    }
}
