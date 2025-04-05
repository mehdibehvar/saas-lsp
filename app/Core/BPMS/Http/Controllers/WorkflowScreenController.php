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

use App\Core\BPMS\Criteria\WaitingForDistribution;
use App\Core\BPMS\Entities\Source;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskDateRange;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Http\Requests\WorkflowScreenRequest;
use App\Core\BPMS\Http\Responses\WorkflowScreenResponse;
use App\Core\BPMS\Mappers\SearchParamMapper;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\BPMS\Services\TaskSearch\SearchService;
use App\Core\BPMS\Services\TaskSeparator\TaskSeparator;
use App\Core\BPMS\Utilities\TaskScopeFilterUtility;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkflowScreenController
{
    public function toScreen(Request $request)
    {
        $type       = $request->get('type');
        try {
            $type = WorkflowType::from($type);
        } catch (\Throwable $exception){
            return WebResponse::redirectFailed(
                'bpms.workflow.list',
                \sprintf('فرایندی از نوع %s یافت نشد!', $type)
            );
        }
        $workflowId = $request->get('workflow_id');
        $menu       = $request->get('menu');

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
                \sprintf('فرایندی از نوع %s یافت نشد!', $type->toPersian())
            );
        }

        return WebResponse::redirectWithParameter(
            'bpms.workflow.screen',
            [
                'workflow' => $workflow->id,
                'menu'     => $menu ?? '',
            ]
        );
    }

    public function screen(
        Workflow $workflow,
        WorkflowScreenRequest $request,
        WorkflowRepository $workflowRepository,
        TaskRepository $taskRepository
    ) {
        $user             = Auth::user();
        $params           = SearchParamMapper::requestMap($user, $request);
        $relatedWorkflows = $workflowRepository
            ->relatedWorkflows($workflow->type, $params)
        ;
        $workflow->load(['variables', 'states', 'failureReasons']);
        $sources = Source::query()->where('is_manually', '=', true)->get();
        $separatedTasks = resolve(TaskSeparator::class)->separate($workflow, $params);
        $owner          = $request->filled('owner') ? User::query()->find($request->get('owner')) : null;
        $baseQuery      = resolve(SearchService::class)
            ->execute(Task::query(), $params)
            ->where('workflow_id', '=', $workflow->id)
            ->whereHas('state', static function (Builder $query): void {
                $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
            })
        ;
        $delayedTasksCount = $baseQuery
            ->clone()
            ->whereNotNull('next_followup_date')
            ->where('next_followup_date', '<', now())
            ->count()
        ;
        $emergencyTasksCount = $baseQuery
            ->clone()
            ->where('priority', '=', TaskPriority::Emergency)
            ->count()
        ;
        $tCWaitingForDispatch = $taskRepository
            ->pushCriteria(new WaitingForDistribution($workflow->id))
            ->count()
        ;

        return WorkflowScreenResponse::screen(
            workflow:             $workflow,
            params:               $params,
            relatedWorkflows:     $relatedWorkflows,
            separatedTasks:       $separatedTasks,
            taskPriority:         TaskPriority::cases(),
            successProbabilities: SuccessProbability::cases(),
            owner:                $owner,
            tCWaitingForDispatch: $tCWaitingForDispatch,
            delayedTasksCount:    $delayedTasksCount,
            emergencyTasksCount:  $emergencyTasksCount,
            taskScopes:           TaskDateRange::cases(),
            taskScopeValue:       TaskScopeFilterUtility::getValue($request),
            sources:              $sources
        );
    }
}
