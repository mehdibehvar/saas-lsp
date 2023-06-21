<?php

namespace App\Core\General\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class PersistToTableSeeder extends Seeder
{
    public function run()
    {
        Artisan::call('module:persist-to-table');
        Artisan::call('module:persist-to-table');
    }
}
