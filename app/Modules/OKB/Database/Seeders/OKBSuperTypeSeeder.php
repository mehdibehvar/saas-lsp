<?php

namespace App\Modules\OKB\Database\Seeders;

use App\Core\SuperType\Entities\SuperType;
use App\Core\User\Entities\User;
use App\Modules\OKB\Entities\OKBTopic;
use Illuminate\Database\Seeder;

class OKBSuperTypeSeeder extends Seeder
{
    public function run()
    {
        SuperType::factory()
            ->set('creator_id', User::query()->inRandomOrder()->first()->getKey())
            ->count(8)
            ->create([
                         'entity' => OKBTopic::class,
                     ]);
    }
}
