<?php

namespace App\Modules\Gamification\Database\factories;

use App\Modules\Gamification\Entities\Gift;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserGiftFactory extends Factory
{
    protected $model = Gift::class;

    public function definition()
    {
        return [];
    }
}
