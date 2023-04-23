<?php

namespace App\Core\User\Database\Factories;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'real_name' => $fakerFa->name,
            'display_name' => $fakerFa->name,
            'code' => rand(111111, 999999),
            'email' => $this->faker->email,
            'password' => $this->faker->password,
        ];
    }
}
