<?php

namespace App\Modules\Messenger\Conversation\Database\seeders;

use App\Modules\Messenger\Conversation\Entities\Conversation;
use Illuminate\Database\Seeder;

class ConversationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Conversation::factory()->count(20)->create();
    }
}
