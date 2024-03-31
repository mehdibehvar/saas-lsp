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

namespace App\Core\BPMS\Http\Controllers;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskDateRange;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Services\TaskSearch\CRMSearchParams;
use App\Core\BPMS\Services\TaskSearch\SearchService;
use App\Core\BPMS\Services\TaskSeparator\TaskSeparator;
use App\Core\BPMS\Validators\WorkflowScreenValidator;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\OrNull;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class WorkflowScreenController
{
    public function toScreen(Request $request)
    {
        $type       = $request->get('type');
        $workflowId = $request->get('workflow_id');

        /** @var null|Workflow $workflow */
        $workflow = Workflow::query()
            ->when(
                $workflowId,
                static function (Builder $query) use ($workflowId): void {
                    $query->where('id', '=', $workflowId);
                },
                static function (Builder $query) use ($type): void {
                    $query->where('type', '=', $type)
                        ->orderByDesc('is_default')
                    ;
                }
            )
            ->first()
        ;

        if (!$workflow) {
            return WebResponse::redirectFailed(
                'bpms.workflow.list',
                sprintf('فرایندی از نوع %s یافت نشد!', $type)
            );
        }

        return WebResponse::redirectWithParameter(
            'bpms.workflow.screen',
            [
                'workflow' => $workflow->id,
                'menu'     => 'crm',
            ]
        );
    }

    public function screen(Workflow $workflow, Request $request, SearchService $searchService)
    {
        $validator     = WorkflowScreenValidator::validateOrFail($request->all());
        $taskPriority  = TaskPriority::cases();
        $allDateRanges = TaskDateRange::all();
        $params        = (new CRMSearchParams(UserService::user()))
            ->setSearchKey(OrNull::stringOrNull($validator->get('s')))
            ->setShowAny((bool)$validator->get('showAny'))
            ->setEntityType($validator->get('entity_type'))
            ->setEntityId($validator->get('entity_id'))
            ->setDateRange($validator->get('date_range', collect(array_keys($allDateRanges))->first()))
            ->setFromDate($validator->get('from_date'))
            ->setToDate($validator->get('to_date'))
            ->setFailureReason($validator->get('failureReason'))
            ->setOwner($validator->get('owner'))
        ;

        $relatedWorkflows = Workflow::query()
            ->select('name_fa', 'id')
            ->withCount([
                'tasks' => static fn ($query) => $searchService->execute($query, $params)
                    ->whereNot('current_state_position', 'LIKE', '%final%'),
            ])
            ->where('type', '=', $workflow->type)
            ->get()
        ;
        $canInsertTasks = Gate::inspect('canInsertTasks', [Workflow::class, $workflow])->allowed();

        $workflow->load(['variables', 'states', 'failureReasons']);
        $tasks = $searchService->execute(Task::query(), $params)
            ->withCount(['followups'])
            ->with(['user', 'owner', 'entity', 'state'])
            ->orderByDesc('priority')
            ->orderBy('next_followup_date')
            ->limit(1500)
            ->get()
        ;
        $separatedTasks = (new TaskSeparator($workflow, $tasks))->separate();
        $owner          = $request->filled('owner') ? User::query()->find($request->get('owner')) : null;

        return WebResponse::view(
            'modules.bpms.screen.index',
            array_merge(
                compact(
                    'workflow',
                    'relatedWorkflows',
                    'allDateRanges',
                    'separatedTasks',
                    'taskPriority',
                    'owner',
                    'canInsertTasks',
                ),
                [
                    'totalTasks'                  => $tasks->count(),
                    'currentUser'                 => $params->currentUser(),
                    'dateRangeParam'              => $params->dateRangeParam(),
                    'relatedEntity'               => $params->relatedEntity(),
                    'userHaveMinAccessSupervisor' => has_min_access(RoleLevel::Supervisor, 'bpms'),
                ]
            )
        );
    }
}
