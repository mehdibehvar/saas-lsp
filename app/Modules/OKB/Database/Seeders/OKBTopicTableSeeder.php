<?php

namespace App\Modules\OKB\Database\Seeders;

use App\Core\SuperType\Entities\SuperType;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Core\User\Entities\User;
use App\Modules\OKB\Entities\OKBTopic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class OKBTopicTableSeeder extends Seeder
{
    public function run()
    {
        $usersIds = SevenGuysSeeder::getRandomUserId(5);
        $types = SuperType::query()
            ->where('entity_type', '=', 'okb_topics')
            ->pluck('id')->toArray();

        $usersIds->each(fn($userId) => OKBTopic::factory()
            ->create([
                'creator_id' => $userId,
                'super_type_id' => Arr::random($types)
            ]));
    }
}
