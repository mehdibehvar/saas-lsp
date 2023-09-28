<?php

namespace App\Modules\OKB\Database\Seeders;

use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\OKB\Entities\OKBReply;
use App\Modules\OKB\Entities\OKBTopic;
use Illuminate\Database\Seeder;

class OKBReplyTableSeeder extends Seeder
{
    public function run()
    {
        $topicIds = OKBTopic::query()->pluck('id');
        $usersIds = SevenGuysSeeder::getRandomUserId(15);

        $topicIds->each(fn($topicId) => OKBReply::factory()
            ->count(rand(1, 3))
            ->create([
                'replier_id' => $usersIds->random(),
                'okb_topic_id' => $topicId,
            ]));
    }
}
