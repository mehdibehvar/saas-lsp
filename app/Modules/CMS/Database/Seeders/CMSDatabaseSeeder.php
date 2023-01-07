<?php

namespace Modules\CMS\Database\Seeders;

ini_set('memory_limit', '-1');

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class CMSDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $this->call([
            PostTableSeeder::class,
        ]);
    }
}
