<?php

namespace Modules\CMS\Database\Seeders;

ini_set('memory_limit', '-1');

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class CMSDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call([
            TermTableSeeder::class,
            PostTableSeeder::class,
        ]);
    }
}
