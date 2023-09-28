<?php

namespace App\Modules\Support\Database\Seeders;

use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Seeder;

class ReplyTableSeeder extends Seeder
{
    public function run()
    {
        $usersIds = SevenGuysSeeder::getRandomUserId(15);
        $topicIds = Topic::query()->pluck('id');

        $topicIds->each(fn($topicId) => Reply::factory()
            ->count(rand(1,3))
            ->create([
                'topic_id' => $topicId,
                'replier_id' => $usersIds->random()
            ]));
    }
}
