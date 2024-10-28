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

use App\Core\BPMS\Entities\WorkflowVariable;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class WorkflowVariableTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'workflow',
        'state',
    ];

    /** You can un-comment fields that want never present:
     * 'display_in_client_form',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'display_in_client_form',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'display_in_client_form',
     * ];*/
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
