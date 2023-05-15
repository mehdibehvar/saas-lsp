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
        foreach ($courses as $courseId => $userId) {
            foreach (range(1, rand(2, 6)) as $item) {
                Module::factory()
                    ->create([
                        'created_by' => $userId,
                        'course_id' => $courseId,
                        'order' => $item
                    ]);
            }
        }
    }
}
