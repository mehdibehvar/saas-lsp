<?php

namespace App\Modules\OKB\Database\Seeders;

use App\Core\SuperType\Entities\SuperType;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use Illuminate\Database\Seeder;

class OKBSuperTypeSeeder extends Seeder
{
    public function run()
    {
        $usersIds = SevenGuysSeeder::getRandomUserId(5);
        $usersIds->each(fn($userId) => SuperType::factory()
            ->create([
                'creator_id' => $userId,
                'entity_type' => 'okb_topics',
            ]));
    }
}
