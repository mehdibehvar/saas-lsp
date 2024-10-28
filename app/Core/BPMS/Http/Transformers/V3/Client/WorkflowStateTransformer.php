<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Http\Transformers\V3\Client;

use App\Core\AutoAction\Http\Transformers\V3\Client\AutoActionTransformer;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\Notify\Http\Transformers\V3\Client\NotificationMessageTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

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
     * 'order',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'order',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'order',
     * ];*/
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
