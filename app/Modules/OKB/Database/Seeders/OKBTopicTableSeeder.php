<?php

namespace App\Modules\OKB\Database\Seeders;

use App\Modules\OKB\Entities\OKBTopic;
use Illuminate\Database\Seeder;

class OKBTopicTableSeeder extends Seeder
{
    public function run()
    {
        OKBTopic::factory()
            ->count(15)
            ->create();
    }
}
