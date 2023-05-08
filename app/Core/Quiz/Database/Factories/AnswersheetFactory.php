<?php

namespace App\Core\Quiz\Database\Factories;

use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Enums\AnswersheetStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class AnswersheetFactory extends Factory
{
    protected $model = Answersheet::class;

    public function definition()
    {
        $faker_fa = \Faker\Factory::create('fa_IR');

        return [
            'quiz_id' => 0,
            'user_id' => 0,
            'corrected_by' => 0,
            'point' => rand(1, 9999),
            'note' => $faker_fa->realText(rand(50, 150)),
            'is_time_up' => rand(0, 1),
            'status' => $this->faker->randomElement(AnswersheetStatus::cases())->value,
            'starts_at' => $startedAt = Carbon::now()->subDays(rand(1, 10)),
            'corrected_at' => $startedAt->addDays(rand(1, 5)),
            'ends_at' => $startedAt->addDays(rand(1, 3)),
        ];
    }
}
