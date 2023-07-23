<?php

namespace App\Core\BPMS\Database\Seeders;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use Illuminate\Database\Seeder;

class WorkflowStateSeeder extends Seeder
{
    public function run()
    {
        $ids = Workflow::query()->pluck('id');
        $ids->each(
            fn($id) => WorkflowState::factory()->count(rand(1, 3))->create(['workflow_id' => $id])
        );
    }
}
