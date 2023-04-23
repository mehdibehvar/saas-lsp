<?php

namespace App\Modules\OKB\Database\Seeders;

use App\Core\User\Entities\User;
use App\Modules\OKB\Entities\OKBReply;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Seeder;

class OKBReplyTableSeeder extends Seeder
{
    public function run()
    {
        OKBReply::factory()
            ->set('replier_id', User::query()->inRandomOrder()->first()->getKey())
            ->set('okb_topic_id', Topic::query()->inRandomOrder()->first()->getKey())
            ->count(30)
            ->create();
    }
}
