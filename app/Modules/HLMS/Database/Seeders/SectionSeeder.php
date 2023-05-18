<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    public function run()
    {
        $sections = Lesson::query()->pluck('created_by', 'id');
        foreach ($sections as $lessonId => $userId) {
            foreach (range(1, rand(2, 6)) as $item) {
                Section::factory()
                    ->create([
                        'created_by' => $userId,
                        'lesson_id' => $lessonId,
                        'order' => $item
                    ]);
            }
        }
    }
}
