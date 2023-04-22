<?php

namespace App\Modules\Support\Database\Seeders;

use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Seeder;

class ReplyTableSeeder extends Seeder
{
    public function run()
    {
        Reply::factory()
            ->set('replier_id', User::query()->inRandomOrder()->first()->getKey())
            ->set('topic_id', Topic::query()->inRandomOrder()->first()->getKey())
            ->count(30)
            ->create();
    }
}
