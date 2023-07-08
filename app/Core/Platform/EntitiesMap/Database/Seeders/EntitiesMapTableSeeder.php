<?php

namespace App\Core\Platform\EntitiesMap\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class EntitiesMapTableSeeder extends Seeder
{
    public function run()
    {
        Cache::forget('morph-map-relations');
        Artisan::call('fetch:entitiesMap');
    }
}
