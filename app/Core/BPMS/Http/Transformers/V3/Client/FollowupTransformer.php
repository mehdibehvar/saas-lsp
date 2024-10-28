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

use App\Core\BPMS\Entities\Followup;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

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
     * 'type',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'type',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'type',
     * ];*/
    public function includeCreator(Followup $followup): Item
    {
        $creator = $followup->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeReferTo(Followup $followup): Item
    {
        $referTo = $followup->referTo;

        return $this->item($referTo, new SafeUserTransformer($this->request), 'referTo');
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
