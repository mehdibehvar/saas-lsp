<?php

namespace App\Core\Platform\Database\Factories;

use App\Core\Platform\Entities\Theme;
use App\Core\Platform\Enums\ThemeMode;
use Illuminate\Database\Eloquent\Factories\Factory;

class ThemeFactory extends Factory
{
    protected $model = Theme::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'created_by' => 1,
            'mode' => $this->faker->randomElement(ThemeMode::cases())->value,
            'version' => 1,
            'name_fa' => $fakerFa->realText(rand(50, 150)),
            'name_en' => $this->faker->title,
            'variables' => ['test' => 'test'],
            'is_current' => false,
        ];
    }
}
