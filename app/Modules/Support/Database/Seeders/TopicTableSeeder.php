<?php

namespace App\Modules\Support\Database\Seeders;

use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Seeder;

class TopicTableSeeder extends Seeder
{
    public function run()
    {
        Topic::factory()
            ->set('creator_id', User::query()->inRandomOrder()->first()->getKey())
            ->count(15)
            ->create();
    }
}
