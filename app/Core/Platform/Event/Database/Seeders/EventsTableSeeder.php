<?php

namespace App\Core\Platform\Event\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class EventsTableSeeder extends Seeder
{
    public function run()
    {
        Artisan::call('fetch:events');
    }
}
