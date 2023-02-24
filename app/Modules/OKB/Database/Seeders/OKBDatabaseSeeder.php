<?php

namespace App\Modules\OKB\Database\Seeders;

use Illuminate\Database\Seeder;

class OKBDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
                        OKBEntityCustomTypeSeeder::class,
                        OKBTopicTableSeeder::class,
                        OKBReplyTableSeeder::class,
                    ]);
    }
}
