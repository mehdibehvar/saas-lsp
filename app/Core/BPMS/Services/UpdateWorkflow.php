<?php

namespace App\Core\BPMS\Services;

use App\Core\BPMS\DTOs\WorkflowDTO;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Mappers\WorkflowMapper;

class UpdateWorkflow
{
    public function execute(Workflow $workflow, WorkflowDTO $workflowData): Workflow
    {
        $workflow = WorkflowMapper::entityMap($workflow, $workflowData);
        $workflow->save();

        return $workflow;
    }
}
