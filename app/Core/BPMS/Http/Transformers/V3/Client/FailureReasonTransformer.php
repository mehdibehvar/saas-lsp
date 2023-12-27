<?php

namespace App\Core\BPMS\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\BPMS\Entities\FailureReason;
use App\Core\BPMS\Http\Transformers\V3\Client\WorkflowTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\TaskTransformer;

class FailureReasonTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'workflow',
		'tasks',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'workflow_id',
		'reason',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'workflow_id',
		'reason',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'workflow_id',
		'reason',
	];*/

    public function includeWorkflow(FailureReason $failureReason): Item
    {
        $workflow = $failureReason->workflow;

        return $this->item($workflow, new WorkflowTransformer($this->request), 'workflow');
    }
    public function includeTasks(FailureReason $failureReason): Collection
    {
        $tasks = $failureReason->tasks;

        return $this->collection($tasks, new TaskTransformer($this->request), 'tasks');
    }

}
