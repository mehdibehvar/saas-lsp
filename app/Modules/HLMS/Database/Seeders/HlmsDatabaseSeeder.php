<?php

namespace App\Modules\HLMS\Database\Seeders;

ini_set('memory_limit', '-1');

use Illuminate\Database\Seeder;

class HlmsDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
                        CourseSeeder::class,
                        ModuleSeeder::class,
                        LessonSeeder::class,
                        SectionSeeder::class,
                    ]);
    }
}
