<?php

namespace App\Core\BPMS\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Http\Transformers\V3\Client\WorkflowTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\TaskTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\WorkflowVariableTransformer;
use App\Core\AutoAction\Http\Transformers\V3\Client\AutoActionTransformer;
use App\Core\Notify\Http\Transformers\V3\Client\NotificationMessageTransformer;

class WorkflowStateTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'workflow',
        'tasks',
        'variables',
        'autoActions',
        'eventNotifications',
    ];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
        'id',
        'workflow_id',
        'position',
        'name_en',
        'name_fa',
        'is_active',
        'order',
    ];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
        'id',
        'workflow_id',
        'position',
        'name_en',
        'name_fa',
        'is_active',
        'order',
    ];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
        'id',
        'workflow_id',
        'position',
        'name_en',
        'name_fa',
        'is_active',
        'order',
    ];*/

    public function includeWorkflow(WorkflowState $workflowState): Item
    {
        $workflow = $workflowState->workflow;

        return $this->item($workflow, new WorkflowTransformer($this->request), 'workflow');
    }

    public function includeTasks(WorkflowState $workflowState): Collection
    {
        $tasks = $workflowState->tasks;

        return $this->collection($tasks, new TaskTransformer($this->request), 'tasks');
    }

    public function includeVariables(WorkflowState $workflowState): Collection
    {
        $variables = $workflowState->variables;

        return $this->collection($variables, new WorkflowVariableTransformer($this->request), 'variables');
    }

    public function includeAutoActions(WorkflowState $workflowState): Collection
    {
        $autoActions = $workflowState->autoActions;

        return $this->collection($autoActions, new AutoActionTransformer($this->request), 'autoActions');
    }

    public function includeEventNotifications(WorkflowState $workflowState): Collection
    {
        $eventNotifications = $workflowState->eventNotifications;

        return $this->collection(
            $eventNotifications,
            new NotificationMessageTransformer($this->request),
            'eventNotifications'
        );
    }

}
