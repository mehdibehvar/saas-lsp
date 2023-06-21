<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Subscription;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    public function run()
    {
        $users = SevenGuysSeeder::getRandomUserId(-1);
        $courses = Course::query()->pluck('created_by', 'id');
        $users->each(
            fn($userId) => $courses->each(
                fn($creatorId, $courseId) => Subscription::factory()
                    ->create([
                        'user_id' => $userId,
                        'created_by' => $creatorId,
                        'course_id' => $courseId,
                        'is_active' => 1,
                    ])
            )
        );

    }
}
