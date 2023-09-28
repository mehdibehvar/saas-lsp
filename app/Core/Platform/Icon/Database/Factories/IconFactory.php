<?php

namespace App\Core\Platform\Icon\Database\Factories;

use App\Core\Platform\Icon\Entities\Icon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class IconFactory extends Factory
{
    protected $model = Icon::class;

    public function definition()
    {
        return [
            'code' => Str::random(4),
            'class' => Str::random(5),
            'keywords' => [Str::random(3), Str::random(4), Str::random(6), Str::random(15)],
            'use_count' => rand(0, 50),
        ];
    }
}
