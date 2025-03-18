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

namespace App\Core\BPMS\Http\Responses;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskDateRange;
use App\Core\BPMS\Services\TaskSearch\CRMSearchParams;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;

class WorkflowScreenResponse
{
    public static function screen(
        Workflow        $workflow,
        CRMSearchParams $params,
        Collection      $relatedWorkflows,
        Collection      $separatedTasks,
        array           $taskPriority,
        array           $successProbabilities,
        ?User           $owner,
        int             $tCWaitingForDispatch,
        int             $delayedTasksCount,
        int             $emergencyTasksCount,
        array           $taskScopes,
        TaskDateRange   $taskScopeValue,
        Collection      $sources,
    ) {
        return WebResponse::view(
            'modules.bpms.screen.index',
            array_merge(
                compact(
                    'workflow',
                    'relatedWorkflows',
                    'separatedTasks',
                    'taskPriority',
                    'owner',
                    'tCWaitingForDispatch',
                    'delayedTasksCount',
                    'emergencyTasksCount',
                    'taskScopes',
                    'taskScopeValue',
                    'sources',
                    'successProbabilities',
                ),
                [
                    'currentUser'                 => $params->currentUser,
                    'dateRangeParam'              => $params->dateRange,
                    'relatedEntity'               => $params->relatedEntity(),
                    'userHaveMinAccessSupervisor' => has_min_access(RoleLevel::Supervisor, 'bpms'),
                    'userCanDistributeTheTask'    => Gate::inspect('distributionTasks', [Workflow::class, $workflow])
                        ->allowed(),
                    'canImportTasks' => Gate::inspect('canImportTasks', [Workflow::class, $workflow])
                        ->allowed(),
                ]
            )
        );
    }
}
