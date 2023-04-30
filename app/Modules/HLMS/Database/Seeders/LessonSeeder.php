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
        $modules->each(
            fn($userId, $moduleId) => Lesson::factory()
                ->count(rand(1,6))
                ->create([
                             'created_by' => $userId,
                             'module_id' => $moduleId,
                         ])
        );
    }
}
