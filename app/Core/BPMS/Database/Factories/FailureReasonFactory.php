<?php

namespace App\Core\BPMS\Database\Factories;

use App\Core\BPMS\Entities\FailureReason;
use Illuminate\Database\Eloquent\Factories\Factory;

class FailureReasonFactory extends Factory
{
    protected $model = FailureReason::class;

    public function definition(): array
    {
        return [
            'reason' => $this->faker->realText(30),
        ];
    }
}
