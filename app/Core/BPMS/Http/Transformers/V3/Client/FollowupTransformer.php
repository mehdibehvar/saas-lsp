<?php

namespace App\Core\BPMS\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\BPMS\Entities\Followup;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\TaskTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\WorkflowStateTransformer;

class FollowupTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
		'referTo',
		'task',
		'currentState',
		'nextState',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'task_id',
		'type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'task_id',
		'type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'task_id',
		'type',
	];*/

    public function includeCreator(Followup $followup): Item
    {
        $creator = $followup->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }
    public function includeReferTo(Followup $followup): Item
    {
        $referTo = $followup->referTo;

        return $this->item($referTo, new UserTransformer($this->request), 'referTo');
    }
    public function includeTask(Followup $followup): Item
    {
        $task = $followup->task;

        return $this->item($task, new TaskTransformer($this->request), 'task');
    }
    public function includeCurrentState(Followup $followup): Item
    {
        $currentState = $followup->currentState;

        return $this->item($currentState, new WorkflowStateTransformer($this->request), 'currentState');
    }
    public function includeNextState(Followup $followup): Item
    {
        $nextState = $followup->nextState;

        return $this->item($nextState, new WorkflowStateTransformer($this->request), 'nextState');
    }

}
