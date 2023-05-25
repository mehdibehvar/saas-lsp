<?php

namespace App\Modules\HLMS\Database\Seeders;

ini_set('memory_limit', '-1');

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class HlmsDatabaseSeeder extends Seeder
{
    public function run()
    {
        Cache::forget('entity_map');

        $this->call([
            CourseSeeder::class,
            ModuleSeeder::class,
            LessonSeeder::class,
            SectionSeeder::class,
            SubscriptionSeeder::class,
            SectionQuestionSeeder::class,
        ]);
    }
}
