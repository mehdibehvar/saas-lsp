<?php

namespace App\Modules\OKB\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class OkbDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
                        OKBEntityCustomTypeSeeder::class,
                    ]);
    }
}
