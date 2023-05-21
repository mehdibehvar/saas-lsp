<?php

namespace App\Modules\CMS\Database\Seeders;

ini_set('memory_limit', '-1');

use Illuminate\Database\Seeder;

class CMSDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            PostTableSeeder::class,
            CMSHooksTableSeeder::class,
        ]);
    }
}
