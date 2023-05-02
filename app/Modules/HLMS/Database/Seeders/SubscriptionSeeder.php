<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Subscription;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    public function run()
    {
        $courses = Course::query()->pluck('created_by', 'id');
        $courses->each(
            fn($userId, $courseId) => Subscription::factory()
                ->set('user_id', User::query()->inRandomOrder()->first()->getKey())
                ->count(rand(2, 5))
                ->create([
                    'created_by' => $userId,
                    'course_id' => $courseId,
                ])
        );
    }
}
