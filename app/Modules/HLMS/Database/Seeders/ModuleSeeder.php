<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run()
    {
        $courses = Course::query()->pluck('created_by', 'id');
        $courses->each(
            fn($userId, $courseId) => Module::factory()
                ->count(rand(1,6))
                ->create([
                             'created_by' => $userId,
                             'course_id' => $courseId,
                         ])
        );
    }
}
