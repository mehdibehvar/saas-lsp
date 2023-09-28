<?php

namespace App\Core\BI\Database\factories;

use App\Core\BI\Entities\Dashboard;
use Illuminate\Database\Eloquent\Factories\Factory;

class DashboardFactory extends Factory
{
    protected $model = Dashboard::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'slug' => $this->faker->slug,
            'name_en' => $this->faker->realText(rand(35, 50)),
            'name_fa' => $fakerFa->realText(rand(35, 50)),
            'order' => rand(1, 99),
            'allowed_roles' => [],
            'allowed_users' => [],
        ];
    }
}
