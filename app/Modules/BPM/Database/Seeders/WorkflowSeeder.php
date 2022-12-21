<?php

namespace Modules\BPM\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;

class WorkflowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
//        ->has(WorkflowState::factory()->count(4)->create())
        foreach (range(1, 4) as $item) {
            Workflow::factory()->count(3)->create();
        }
    }
}
