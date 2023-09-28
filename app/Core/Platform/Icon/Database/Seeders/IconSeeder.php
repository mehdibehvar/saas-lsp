<?php

namespace App\Core\Platform\Icon\Database\Seeders;

ini_set('memory_limit', '-1');

use App\Core\Platform\Icon\Listeners\FetchIcons;
use Illuminate\Database\Seeder;

class IconSeeder extends Seeder
{
    public function run()
    {
        FetchIcons::dispatch();
    }
}
