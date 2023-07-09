<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run()
    {
        $users = SevenGuysSeeder::getRandomUserId(-1);
        $courses = Course::query()->pluck('created_by', 'id');
        $users->each(
            fn($userId) => $courses->each(
                fn($creatorId, $courseId) => Enrollment::factory()
                    ->create([
                        'type' => EnrollmentType::HlmsCourse->value,
                        'user_id' => $userId,
                        'created_by' => $creatorId,
                        'entity_type' => 'hlms_courses',
                        'entity_id' => $courseId,
                    ])
            )
        );

    }
}
