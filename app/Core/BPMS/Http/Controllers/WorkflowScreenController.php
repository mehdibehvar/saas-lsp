<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\TaskDateRange;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\TaskSeparatorService\TaskSeparator;
use App\Core\BPMS\TaskSearchService\CRMSearchParams;
use App\Core\BPMS\TaskSearchService\SearchService;
use App\Core\BPMS\Validators\TaskGloballySearchValidator;
use App\Core\BPMS\Validators\WorkflowScreenValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class WorkflowScreenController
{
    public function toScreen(Request $request)
    {
        $type = $request->get('type');
        $workflowId = $request->get('workflow_id');
        /* @var ?Workflow $workflow */
        $workflow = Workflow::query()
            ->when(
                $workflowId,
                function (Builder $query) use ($workflowId) {
                    $query->where('id', '=', $workflowId);
                },
                function (Builder $query) use ($type) {
                    $query->where('type', '=', $type)
                        ->orderByDesc('is_default');
                }
            )
            ->first();

        if (!$workflow) {
            return WebResponse::redirectFailed('bpms.workflow.list', "فرایندی از نوع $type یافت نشد!");
        }

        return WebResponse::redirectWithParameter(
            'bpms.workflow.screen',
            ['workflow' => $workflow->id, 'menu' => 'crm']
        );
    }

    public function screen(Workflow $workflow, Request $request, SearchService $searchService)
    {
        $validator = WorkflowScreenValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return WebResponse::redirectWithParameter('bpms.workflow.screen', ['workflow' => $workflow->id])
                ->withErrors($validator->errors());
        }

        $allDateRanges = TaskDateRange::all();
        $params = (new CRMSearchParams(UserService::user()))
            ->setSearchKey($validator->get('s'))
            ->setShowAny($validator->get('showAny'))
            ->setEntityType($validator->get('entity_type'))
            ->setEntityId($validator->get('entity_id'))
            ->setDateRange($validator->get('date_range', collect(array_keys($allDateRanges))->first()))
            ->setFromDate($validator->get('from_date'))
            ->setToDate($validator->get('to_date'))
            ->setFailureReason($validator->get('failureReason'))
            ->setOwner($validator->get('owner'));

        $relatedWorkflows = Workflow::query()
            ->select('name_fa', 'id')
            ->withCount([
                'tasks' => fn($query) => $searchService->execute($query, $params)
                    ->whereNot('current_state_position', 'LIKE', '%final%')
            ])
            ->where('type', '=', $workflow->type)
            ->get();

        $workflow->load(['variables', 'states', 'failureReasons']);
        $tasks = $searchService->execute(Task::query(), $params)
            ->withCount(['followups'])
            ->with(['user', 'owner', 'entity', 'state'])
            ->orderByDesc('priority')
            ->orderByDesc('next_followup_date')
            ->limit(1500)
            ->get();
        $separatedTasks = (new TaskSeparator($workflow, $tasks))->separate();

        return WebResponse::view(
            'modules.bpms.workflow.screen',
            array_merge(
                compact('workflow', 'relatedWorkflows', 'allDateRanges', 'separatedTasks'),
                [
                    'totalTasks' => $tasks->count(),
                    'currentUser' => $params->currentUser(),
                    'dateRangeParam' => $params->dateRangeParam(),
                    'relatedEntity' => $params->relatedEntity(),
                    'userHaveMinAccessSupervisor' => has_min_access(RoleLevel::Supervisor, 'bpms'),
                    'owner' => $request->filled('owner') ? User::query()->find($request->get('owner')) : null,
                ]
            )
        );
    }

    public function getModal(Task $task, Request $request)
    {
        $currentTab = $request->get('tab');
        $workflow = $task->workflow;
        $workflow->load(['states', 'variables']);
        $task->load(['state', 'user', 'creator', 'owner']);
        $nextTask = $workflow->tasks()
            ->where('id', '!=', $task->id)
            ->when($task->next_followup_date, function (Builder $query) use ($task) {
                $query->where('next_followup_date', '>', $task->next_followup_date);
            })
            ->orderBy('next_followup_date')
            ->first();

        $followups = Followup::query()
            ->with(['task', 'task.workflow', 'task.entity', 'creator', 'currentState'])
            ->whereHas('task', function (Builder $query) use ($task) {
                $query
                    ->when($task->user_id, function (Builder $query) use ($task) {
                        $query->where('user_id', '=', $task->user_id);
                    })
                    ->when($task->mobile, function (Builder $query) use ($task) {
                        $query->where('mobile', '=', $task->mobile);
                    })
                    ->when($task->email, function (Builder $query) use ($task) {
                        $query->where('email', '=', $task->email);
                    });
            })
            ->orderByDesc('created_at')
            ->get();

        $enrollments = Enrollment::query()
            ->with(['entity', 'user'])
            ->where(function (Builder $query) use ($task) {
                $query->where('user_id', '=', $task->user_id)
                    ->orWhereHas('user', function (Builder $query) use ($task) {
                        $query
                            ->where(function (Builder $query) use ($task) {
                                $query
                                    ->when(!is_null($task->mobile), function (Builder $query) use ($task) {
                                        $query->orWhere('mobile', '=', $task->mobile);
                                    })
                                    ->when(!is_null($task->email), function (Builder $query) use ($task) {
                                        $query->orWhere('email', '=', $task->email);
                                    });
                            });
                    });
            })
            ->orderByDesc('created_at')
            ->get();

        $taskEnrollments = $enrollments
            ->where('entity_type', '=', $task->entity_type)
            ->where('entity_id', '=', $task->entity_id);
        $taskFollowups = $followups->where('task_id', '=', $task->id)->toBase()->merge($taskEnrollments);

        $otherEnrollments = $enrollments->whereNotIn('id', $taskEnrollments->pluck('id'));
        $otherFollowups = $followups->where('task_id', '!=', $task->id)->toBase()->merge($otherEnrollments);

        $notices = Followup::query()
            ->with(['task', 'task.entity', 'creator', 'currentState'])
            ->whereHas('task', function (Builder $query) use ($task) {
                $query
                    ->when($task->user_id, function (Builder $query) use ($task) {
                        $query->where('user_id', '=', $task->user_id);
                    })
                    ->when($task->mobile, function (Builder $query) use ($task) {
                        $query->where('mobile', '=', $task->mobile);
                    })
                    ->when($task->email, function (Builder $query) use ($task) {
                        $query->where('email', '=', $task->email);
                    });
            })
            ->where('type', '=', FollowupType::Notice->value)
            ->orderByDesc('created_at')
            ->get();

        $taskRelatedCoupons = Coupon::query()
            ->with('creator')
            ->where('owner_type', '=', $task->getMorphClass())
            ->where('owner_id', '=', $task->id)
            ->latest()
            ->get();

        $userHaveMinAccessSupervisor = has_min_access(RoleLevel::Supervisor, 'bpms');
        $html = WebResponse::viewRender(
            'modules.bpms.workflow.followup-modal._index',
            compact('task', 'workflow', 'nextTask',
                'taskFollowups', 'otherFollowups', 'taskRelatedCoupons',
                'notices', 'currentTab', 'enrollments', 'userHaveMinAccessSupervisor')
        );

        return JsonResponse::success('', compact('html'));
    }

    public function globallySearch(Request $request, SearchService $searchService)
    {
        $validator = TaskGloballySearchValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $searchKey = $validator->get('s');
        $type = $validator->get('type');
        $params = (new CRMSearchParams(UserService::user()))
            ->setSearchKey($searchKey)
            ->setType(WorkflowType::from($type));
        $tasksSearchResult = $searchService->execute(Task::query(), $params)
            ->withCount(['followups'])
            ->with(['user', 'owner', 'entity', 'state', 'workflow'])
            ->orderByDesc('next_followup_date')->get();

        $html = WebResponse::viewRender(
            'modules.bpms.workflow.screen-partials._globally-search-result',
            compact('tasksSearchResult', 'searchKey', 'type')
        );

        return JsonResponse::success('', compact('html'));
    }
}
