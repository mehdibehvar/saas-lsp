<?php

namespace App\Modules\BPM\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\BPM\Entities\Task;

class TaskTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Task::factory()->count(3)->create();
    }
}
