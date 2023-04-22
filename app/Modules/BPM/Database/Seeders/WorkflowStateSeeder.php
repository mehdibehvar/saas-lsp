<?php

namespace App\Modules\BPM\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\BPM\Entities\Workflow\WorkflowState;

class WorkflowStateSeeder extends Seeder
{
    public function run()
    {
        WorkflowState::factory()->count(rand(5, 15))->create();
    }
}
