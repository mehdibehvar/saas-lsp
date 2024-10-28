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

use App\Core\BPMS\Entities\Workflow;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class WorkflowTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'creator',
        'manager',
        'states',
        'variables',
        'primaryVariable',
        'tasks',
        'failureReasons',
        'media',
    ];

    /** You can un-comment fields that want never present:
     * 'merge_finals_in_one_column',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'merge_finals_in_one_column',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'merge_finals_in_one_column',
     * ];*/
    public function includeCreator(Workflow $workflow): Item
    {
        $creator = $workflow->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeManager(Workflow $workflow): Item
    {
        $manager = $workflow->manager;

        return $this->item($manager, new SafeUserTransformer($this->request), 'manager');
    }

    public function includeStates(Workflow $workflow): Collection
    {
        $states = $workflow->states;

        return $this->collection($states, new WorkflowStateTransformer($this->request), 'states');
    }

    public function includeVariables(Workflow $workflow): Collection
    {
        $variables = $workflow->variables;

        return $this->collection($variables, new WorkflowVariableTransformer($this->request), 'variables');
    }

    public function includePrimaryVariable(Workflow $workflow): Collection
    {
        $primaryVariable = $workflow->primaryVariable;

        return $this->collection($primaryVariable, new WorkflowVariableTransformer($this->request), 'primaryVariable');
    }

    public function includeTasks(Workflow $workflow): Collection
    {
        $tasks = $workflow->tasks;

        return $this->collection($tasks, new TaskTransformer($this->request), 'tasks');
    }

    public function includeFailureReasons(Workflow $workflow): Collection
    {
        $failureReasons = $workflow->failureReasons;

        return $this->collection($failureReasons, new FailureReasonTransformer($this->request), 'failureReasons');
    }

    public function includeMedia(Workflow $workflow): Collection
    {
        $media = $workflow->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }
}
