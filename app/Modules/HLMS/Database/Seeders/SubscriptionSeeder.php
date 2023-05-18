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
        $users = User::query()->take(5)->pluck('id');
        $courses = Course::query()->pluck('created_by', 'id');
        $users->each(
            fn($userId) => $courses->each(
                fn($creatorId, $courseId) => Subscription::factory()
                    ->create([
                        'user_id' => $userId,
                        'created_by' => $creatorId,
                        'course_id' => $courseId,
                    ])
            )
        );

    }
}
