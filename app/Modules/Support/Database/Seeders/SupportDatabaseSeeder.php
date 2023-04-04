<?php

namespace App\Modules\Support\Database\Seeders;

ini_set('memory_limit', '-1');

use Illuminate\Database\Seeder;

class SupportDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
                        CommunityTableSeeder::class,
                        TopicTableSeeder::class,
                        ReplyTableSeeder::class,
                    ]);
    }
}
