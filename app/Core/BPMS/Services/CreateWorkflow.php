<?php

namespace App\Core\BPMS\Services;

use App\Core\BPMS\DTOs\WorkflowDTO;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Mappers\WorkflowMapper;

class CreateWorkflow
{
    public function execute(WorkflowDTO $workflowData): Workflow
    {
        $workflow = WorkflowMapper::entityMap(new Workflow(), $workflowData);
        $workflow->save();

        return $workflow;
    }
}
