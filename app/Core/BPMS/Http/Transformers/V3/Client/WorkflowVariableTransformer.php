<?php

namespace App\Core\BPMS\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Http\Transformers\V3\Client\WorkflowTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\WorkflowStateTransformer;

class WorkflowVariableTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'workflow',
		'state',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'workflow_id',
		'name_en',
		'name_fa',
		'validation',
		'type',
		'is_key',
		'display_in_client_form',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'workflow_id',
		'name_en',
		'name_fa',
		'validation',
		'type',
		'is_key',
		'display_in_client_form',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'workflow_id',
		'name_en',
		'name_fa',
		'validation',
		'type',
		'is_key',
		'display_in_client_form',
	];*/

    public function includeWorkflow(WorkflowVariable $workflowVariable): Item
    {
        $workflow = $workflowVariable->workflow;

        return $this->item($workflow, new WorkflowTransformer($this->request), 'workflow');
    }
    public function includeState(WorkflowVariable $workflowVariable): Item
    {
        $state = $workflowVariable->state;

        return $this->item($state, new WorkflowStateTransformer($this->request), 'state');
    }

}
