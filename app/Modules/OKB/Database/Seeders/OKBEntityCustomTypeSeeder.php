<?php

namespace App\Modules\OKB\Database\Seeders;

use App\Core\EntityCustomType\Entities\EntityCustomType;
use App\Modules\OKB\Entities\OKBTopic;
use Illuminate\Database\Seeder;

class OKBEntityCustomTypeSeeder extends Seeder
{
    public function run()
    {
        EntityCustomType::factory()
            ->count(8)
            ->create([
                         'entity' => OKBTopic::class,
                     ]);
    }
}
