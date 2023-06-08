<?php

namespace App\Modules\Dashboard\Database\factories;

use App\Modules\Dashboard\Entities\Widget;
use Illuminate\Database\Eloquent\Factories\Factory;

class WidgetFactory extends Factory
{
    protected $model = Widget::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'slug' => $this->faker->slug,
            'title' => $fakerFa->realText(rand(35, 50)),
            'allowed_roles' => [],
            'allowed_users' => [],
            'required_modules' => [],
            'order' => rand(0, 15),
            'is_active' => rand(0, 1),
        ];
    }
}
