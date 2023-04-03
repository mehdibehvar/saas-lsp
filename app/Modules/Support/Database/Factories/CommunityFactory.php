<?php

namespace App\Modules\Support\Database\Factories;

use App\Modules\Support\Entities\Community;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommunityFactory extends Factory
{
    protected $model = Community::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'slug' => $this->faker->slug,
            'name_en' => $this->faker->unique()->name,
            'name_fa' => $fakerFa->name,
            'icon_image' => 'None',
            'icon_code' => 'None',
            'description' => $fakerFa->paragraph,
            'is_active' => rand(0,1),
        ];
    }
}
