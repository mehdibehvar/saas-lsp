<?php

namespace App\Modules\OKB\Database\Seeders;

use App\Core\EntityCustomType\Entities\EntityCustomType;
use App\Core\User\Entities\User;
use App\Modules\OKB\Entities\OKBTopic;
use Illuminate\Database\Seeder;

class OKBEntityCustomTypeSeeder extends Seeder
{
    public function run()
    {
        EntityCustomType::factory()
            ->set('creator_id', User::query()->inRandomOrder()->first()->getKey())
            ->count(8)
            ->create([
                         'entity' => OKBTopic::class,
                     ]);
    }
}
