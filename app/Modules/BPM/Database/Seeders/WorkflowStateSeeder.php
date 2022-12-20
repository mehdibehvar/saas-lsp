<?php

namespace Modules\BPM\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\BPM\Entities\Workflow\WorkflowState;

class WorkflowStateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (range(1, 4) as $item) {
            WorkflowState::factory()->count(4)->create();
        }
    }
}
