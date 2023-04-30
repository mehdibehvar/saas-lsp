<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    public function run()
    {
        $section = Lesson::query()->pluck('created_by', 'id');
        $section->each(
            fn($userId, $lessonId) => Section::factory()
                ->count(rand(1,6))
                ->create([
                             'created_by' => $userId,
                             'lesson_id' => $lessonId,
                         ])
        );
    }
}
