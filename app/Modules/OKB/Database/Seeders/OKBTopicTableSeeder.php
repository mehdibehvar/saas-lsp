<?php

namespace App\Modules\OKB\Database\Seeders;

use App\Core\SuperType\Entities\SuperType;
use App\Core\User\Entities\User;
use App\Modules\OKB\Entities\OKBTopic;
use Illuminate\Database\Seeder;

class OKBTopicTableSeeder extends Seeder
{
    public function run()
    {
        OKBTopic::factory()
            ->set('creator_id', User::query()->inRandomOrder()->first()->getKey())
            ->set('super_type_id', SuperType::query()
                ->where('entity', '=', OKBTopic::class)
                ->inRandomOrder()->first()->getKey())
            ->count(15)
            ->create();
    }
}
