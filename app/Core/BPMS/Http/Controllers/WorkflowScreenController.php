<?php

declare(strict_types=1);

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
use App\Core\BPMS\Criteria\WaitingForDistribution;
use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\TaskDateRange;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Http\Requests\ManualDistributionRequest;
use App\Core\BPMS\Http\Resources\WaitingForDistributionTasks;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher;
use App\Core\BPMS\Services\TaskSearch\CRMSearchParams;
use App\Core\BPMS\Services\TaskSearch\SearchService;
use App\Core\BPMS\Services\TaskSeparator\TaskSeparator;
use App\Core\BPMS\Validators\WorkflowScreenValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\OrNull;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

    public function screen(
        Workflow       $workflow,
        Request        $request,
        SearchService  $searchService,
        TaskRepository $taskRepository
    ) {
        $validator     = WorkflowScreenValidator::validateOrFail($request->all());
        $taskPriority  = TaskPriority::cases();
        $allDateRanges = TaskDateRange::all();
        $params        = (new CRMSearchParams(Auth::user()))
            ->setSearchKey(OrNull::stringOrNull($validator->get('s')))
            ->setShowAny((bool) $validator->get('showAny'))
            ->setEntityType($validator->get('entity_type'))
            ->setEntityId($validator->get('entity_id'))
            ->setDateRange($validator->get('date_range', TaskDateRange::NextSevenDays->toString()))
            ->setFromDate($validator->get('from_date'))
            ->setToDate($validator->get('to_date'))
            ->setFailureReason($validator->get('failureReason'))
            ->setOwner($validator->get('owner'))
        ;

        $relatedWorkflows = Workflow::query()
            ->select(['name_fa', 'id'])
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
            ->where('workflow_id', '=', $workflow->id)
            ->withCount(['followups'])
            ->with(['user', 'user.media', 'owner', 'owner.media', 'entity', 'state'])
            ->has('workflow')
            ->orderByDesc('priority')
            ->orderBy('next_followup_date')
            ->limit(1500)
            ->get()
        ;
        $separatedTasks = (new TaskSeparator($workflow, $tasks))->separate();
        $owner = $request->filled('owner') ? User::query()->find($request->get('owner')) : null;
        $user = Auth::user();
        $emergencyTasksCount = $tasks
            ->where('priority', '=', TaskPriority::Emergency)
            ->whereNotIn(
                'current_state_position',
                [StatePosition::FinalFailed, StatePosition::FinalClosed, StatePosition::FinalSuccess]
            )
            ->count()
        ;
        $delayedTasksCount = $tasks
            ->whereNotNull('next_followup_date')
            ->where('next_followup_date', '<', now())
            ->whereNotIn(
                'current_state_position',
                [StatePosition::FinalFailed, StatePosition::FinalClosed, StatePosition::FinalSuccess]
            )
            ->count()
        ;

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
                    'emergencyTasksCount',
                    'delayedTasksCount',
                ),
                [
                    'totalTasks'                  => $tasks->count(),
                    'currentUser'                 => $params->currentUser(),
                    'dateRangeParam'              => $params->dateRangeParam(),
                    'relatedEntity'               => $params->relatedEntity(),
                    'userHaveMinAccessSupervisor' => has_min_access(RoleLevel::Supervisor, 'bpms'),
                    'userCanDistributeTheTask'    => $user->id === $workflow->distribution_manager_id
                        || $user->hasPosition(['platform_owner', 'sales_manager', 'bpms_manager']),
                    'tasksCountWaitingForDistribution' => $taskRepository
                        ->pushCriteria(new WaitingForDistribution($workflow->id))
                        ->count(),
                ]
            )
        );
    }

    public function manualDistributionScreen(Workflow $workflow, Request $request, TaskRepository $taskRepository)
    {
        $tasksWaitingForDistribution = $taskRepository
            ->pushCriteria(new WaitingForDistribution($workflow->id))
            ->get()
        ;
        $tasksWaitingForDistribution = WaitingForDistributionTasks::collection($request, $tasksWaitingForDistribution);

        return WebResponse::view(
            'modules.bpms.manual-task-distribution.index',
            compact('tasksWaitingForDistribution', 'workflow')
        );
    }

    public function manualDistribution(
        Workflow $workflow,
        ManualDistributionRequest $request,
        TaskRepository $taskRepository,
        ManualDispatcher $manualDispatcher
    ) {
        $taskIds   = explode(',', $request->get('task_ids'));
        $dateRange = new DateRange(
            now(),
            now()->addHours($request->get('dispatcher_duration'))
        );

        $tasks = $taskRepository
            ->whereIn('id', $taskIds)
            ->get()
        ;
        $distributedTasksCount = 0;
        $chosenOwners          = [];
        foreach ($tasks as $task) {
            $manualDispatcher->dispatch($task, $dateRange, $request->get('owners'));
            if (null === $task->owner_id) {
                continue;
            }
            ++$distributedTasksCount;
            if (!\in_array($task->owner_id, $chosenOwners, true)) {
                $chosenOwners[] = $task->owner_id;
            }
        }

        return JsonResponse::success(
            sprintf(
                '%d تسک موفق برای %d نفر ارسال شد.',
                $distributedTasksCount,
                \count($chosenOwners),
            )
        );
    }
}
