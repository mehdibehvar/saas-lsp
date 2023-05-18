<?php

namespace App\Modules\HLMS\Database\Factories;

use App\Modules\HLMS\Entities\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition()
    {
        return [
            'user_id' => 0,
            'course_id' => 0,
            'created_by' => 0,
            'pay_amount' => rand(10000, 50000),
            'payload' => [],
            'is_active' => rand(0,1),
            'expires_at' => now()->addDays(rand(30, 150)),
        ];
    }
}
