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

use App\Core\BPMS\Entities\FailureReason;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class FailureReasonTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'workflow',
        'tasks',
    ];

    /** You can un-comment fields that want never present:
     * 'reason',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'reason',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'reason',
     * ];*/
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
