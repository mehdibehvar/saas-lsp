<?php

namespace App\Modules\Support\Database\Seeders;

use App\Modules\Support\Entities\Reply;
use Illuminate\Database\Seeder;

class ReplyTableSeeder extends Seeder
{
    public function run()
    {
        Reply::factory()
            ->count(30)
            ->create();
    }
}
