<?php

namespace App\Core\Platform\Quickbar\Database\Factories;

use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuickbarFactory extends Factory
{
    protected $model = QuickbarLink::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'user_id' => 0,
            'icon_class' => ' ',
            'title' => $fakerFa->realText(rand(35, 50)),
            'url' => $this->faker->url,
            'order' => rand(1, 100),
            'is_active' => rand(0, 1),
            'is_global' => rand(0, 1),
            'is_external' => rand(0, 1),
            'is_custom_link' => 1,
        ];
    }
}
