<?php

namespace App\Modules\Support\Database\Seeders;

use Illuminate\Support\Arr;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Seeder;

class TopicTableSeeder extends Seeder
{
    public function run()
    {
        $usersIds = User::query()->take(15)->get('id')->pluck('id')->toArray();
        Topic::factory()
            ->count(15)
            ->create([
                'creator_id' => Arr::random($usersIds)
            ]);
    }
}
