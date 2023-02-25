<?php

namespace App\Modules\Support\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class SupportDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
                        TopicTableSeeder::class,
                        ReplyTableSeeder::class,
                    ]);
    }
}
