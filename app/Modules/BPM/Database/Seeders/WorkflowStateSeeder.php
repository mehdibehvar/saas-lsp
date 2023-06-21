<?php

namespace App\Modules\BPM\Database\Seeders;

use App\Modules\BPM\Entities\Workflow\Workflow;
use Illuminate\Database\Seeder;
use App\Modules\BPM\Entities\Workflow\WorkflowState;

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
