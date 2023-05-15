<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Module;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run()
    {
        $modules = Module::query()->pluck('created_by', 'id');
        foreach ($modules as $moduleId => $userId) {
            foreach (range(1, rand(2, 6)) as $item) {
                Lesson::factory()
                    ->create([
                        'created_by' => $userId,
                        'module_id' => $moduleId,
                        'order' => $item,
                    ]);
            }
        }
    }
}
