<?php

namespace App\Core\BPMS\Database\Seeders;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowVariable;
use Illuminate\Database\Seeder;

class WorkflowVariableSeeder extends Seeder
{
    public function run()
    {
        $ids = Workflow::query()->pluck('id');
        $ids->each(
            fn($id) => WorkflowVariable::factory()->count(rand(3, 9))->create(['workflow_id' => $id])
        );
    }
}
