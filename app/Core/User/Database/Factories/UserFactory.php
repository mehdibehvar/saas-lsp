<?php

namespace App\Core\User\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = \App\Core\User\Entities\User::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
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
