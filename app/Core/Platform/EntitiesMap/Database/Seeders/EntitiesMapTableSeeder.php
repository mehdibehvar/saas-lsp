<?php

namespace App\Core\Platform\EntitiesMap\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class EntitiesMapTableSeeder extends Seeder
{
    public function run()
    {
        Artisan::call('fetch:entitiesMap');
    }
}
