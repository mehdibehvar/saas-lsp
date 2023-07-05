<?php

namespace App\Core\BPMS\Shared\Database\Seeders;

use BPM\Shared\Entities\Workflow\Workflow;
use Illuminate\Database\Seeder;
use BPM\Shared\Entities\Workflow\WorkflowState;

class WorkflowStateSeeder extends Seeder
{
    public function run()
    {
        $ids = Workflow::query()->pluck('id');
        $ids->each(fn($id) => WorkflowState::factory()
            ->create([
                'workflow_id' => $id,
            ]));
    }
}
