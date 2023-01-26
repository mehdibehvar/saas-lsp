<?php

namespace Core\Database\Seeders;

ini_set('memory_limit', '-1');

use Core\Database\Seeders\TermTableSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class CoreDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
//        Model::unguard();

        $this->call([
            TermTableSeeder::class,
            UserSeeder::class,
        ]);
    }
}
