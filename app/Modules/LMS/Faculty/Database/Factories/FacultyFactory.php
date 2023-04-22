<?php

namespace App\Modules\LMS\Faculty\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Faculty\Enums\Level;
use App\Modules\LMS\Faculty\Enums\Status;
use App\Modules\LMS\Faculty\Enums\Type;
use Illuminate\Database\Eloquent\Factories\Factory;

class FacultyFactory extends Factory
{
    protected $model = Faculty::class;

    public function definition()
    {
        return [
            'user_id' => User::query()->inRandomOrder()->first()->getKey(),
            'type' => $this->faker->randomElement(Type::cases())->value,
            'level' => $this->faker->randomElement(Level::cases())->value,
            'status' => $this->faker->randomElement(Status::cases())->value,
        ];
    }
}
