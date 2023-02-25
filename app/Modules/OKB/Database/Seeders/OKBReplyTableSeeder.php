<?php

namespace App\Modules\OKB\Database\Seeders;

use App\Modules\OKB\Entities\OKBReply;
use Illuminate\Database\Seeder;

class OKBReplyTableSeeder extends Seeder
{
    public function run()
    {
        OKBReply::factory()
            ->count(30)
            ->create();
    }
}
