<?php

namespace App\Modules\Support\Database\Seeders;

use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Seeder;

class TopicTableSeeder extends Seeder
{
    public function run()
    {
        $usersIds = SevenGuysSeeder::getRandomUserId(15);

        $usersIds->each(fn($userId) => Topic::factory()->create([
            'creator_id' => $userId
        ]));
    }
}
