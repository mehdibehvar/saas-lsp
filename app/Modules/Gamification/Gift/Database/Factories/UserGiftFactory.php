<?php

namespace App\Modules\Gamification\Gift\Database\Factories;

use App\Modules\Gamification\Gift\Entities\Gift;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserGiftFactory extends Factory
{
    protected $model = Gift::class;

    public function definition()
    {
        return [];
    }
}
