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

namespace App\Core\BPMS\Criteria;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class DelayedTaskCriteria implements CriteriaInterface
{
    public function __construct()
    {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        $workflowTable = (new Workflow())->getTable();
        $stateTable    = (new WorkflowState())->getTable();
        $taskTable     = (new Task())->getTable();

        // @var \App\Core\BPMS\Entities\Task $model
        return $model
            ->select(["{$taskTable}.*"])
            ->join($stateTable, "{$stateTable}.id", '=', "{$taskTable}.state_id")
            ->join($workflowTable, "{$workflowTable}.id", '=', "{$taskTable}.workflow_id")
            ->where("{$stateTable}.max_delayed", '>', 0)
            ->whereNotNull("{$stateTable}.delayed_action_type")
            ->whereRaw("{$taskTable}.next_followup_date < NOW() - INTERVAL {$stateTable}.max_delayed SECOND")
            ->whereColumn("{$workflowTable}.workflow_manager", '!=', "{$taskTable}.owner_id")
        ;
    }
}
