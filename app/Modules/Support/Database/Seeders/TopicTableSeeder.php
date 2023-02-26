<?php

namespace App\Modules\Support\Database\Seeders;

use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Seeder;

class TopicTableSeeder extends Seeder
{
    public function run()
    {
        Topic::factory()
            ->count(15)
            ->create();
    }
}
