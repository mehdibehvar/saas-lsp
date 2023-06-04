<?php

namespace App\Core\Access\Database\Seeders;

ini_set('memory_limit', '-1');

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class InitRoleSeeder extends Seeder
{
    public function run()
    {
        Artisan::call('module:init-roles');
    }
}
