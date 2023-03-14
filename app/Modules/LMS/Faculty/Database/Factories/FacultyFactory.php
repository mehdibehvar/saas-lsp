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
            'type' => Type::cases()[rand(0, (count(Type::cases()) - 1))],
            'level' => Level::cases()[rand(0, count(Level::cases()) - 1)],
            'status' => Status::cases()[rand(0, count(Status::cases()) - 1)],
        ];
    }
}
