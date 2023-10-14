<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Http\Filters\TaskFilter;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function screen(Workflow $workflow, Request $request)
    {
        /* @var User $currentUser */
        $currentUser = UserService::user();
        $relatedTo = $request->get('related_to');
        $showAny = $request->get('showAny');
        $searchKey = $request->get('s');
        if (!empty($searchKey)) {
            $showAny = 1;
        }

        $allDateRanges = DateRange::all();
        $dateRangeParam = $request->get('date_range', collect(array_keys($allDateRanges))->first());
        $isDelayed = str_contains($dateRangeParam, 'delayed');
        $dateRange = DateRange::fromString($dateRangeParam);
        if ($request->filled(['from_date', 'to_date'])) {
            $dateRange = DateRange::custom(
                $request->get('from_date'),
                $request->get('to_date'),
            );
        }

        $relatedWorkflows = Workflow::query()
            ->select('name_fa', 'id')
            ->withCount([
                'tasks' => fn($query) => (new TaskFilter($query))
                    ->onDateRange($dateRange, $isDelayed, $searchKey)
                    ->userTasks($currentUser, (bool)$showAny)
                    ->relatedTo($relatedTo)
                    ->search($searchKey)
            ])
            ->where('type', '=', $workflow->type)
            ->get();

        $workflow->load(['variables', 'states']);
        $tasks = (new TaskFilter())
            ->withCount(['followups'])
            ->with(['user', 'owner', 'entity'])
            ->onDateRange($dateRange, $isDelayed, $searchKey)
            ->userTasks($currentUser, (bool)$showAny)
            ->relatedTo($relatedTo)
            ->search($searchKey)
            ->orderByDesc('priority')
            ->limit(1500)
            ->get();

        $relatedEntity = null;
        if (!empty($relatedTo)) {
            [$tableName, $id] = explode(',', $relatedTo);
            $relatedEntity = DB::table($tableName)->find($id);
        }

        return WebResponse::view(
            'modules.bpms.workflow.screen',
            compact(
                'currentUser', 'workflow',
                'relatedWorkflows', 'tasks', 'allDateRanges',
                'dateRange', 'relatedEntity'
            )
        );
    }

    public function getModal(Workflow $workflow, Task $task, Request $request)
    {
        $currentTab = $request->get('tab');
        $workflow->load('states');
        $task->load([
            'state', 'user',
            'user.enrollments' => function ($query) {
                $query->orderByDesc('created_at');
            }, 'user.enrollments.entity',
        ]);
        $nextTask = $workflow->tasks()
            ->where('id', '!=', $task->id)
            ->when($task->next_followup_date, function (Builder $query) use ($task) {
                $query->where('next_followup_date', '>', $task->next_followup_date);
            })
            ->orderBy('next_followup_date')
            ->first();

        $followups = Followup::query()
            ->with('task', 'task.entity', 'task.user', 'task.owner')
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

        $taskEnrollments = $task->user?->enrollments
            ->where('entity_type', '=', $task->entity_type)
            ->where('entity_id', '=', $task->entity_id);
        $taskFollowups = $followups->where('task_id', '=', $task->id)->toBase()->merge($taskEnrollments);

        $otherEnrollments = $task->user?->enrollments->whereNotIn('id', $taskEnrollments->pluck('id'));
        $otherFollowups = $followups->where('task_id', '!=', $task->id)->toBase()->merge($otherEnrollments);

        $notices = Followup::query()
            ->with('task', 'task.entity', 'task.user', 'task.owner')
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
            ->where('source', '=', "task:$task->id")
            ->latest()
            ->get();

        $html = WebResponse::viewRender(
            'modules.bpms.workflow.followup-modal._index',
            compact('task', 'workflow', 'nextTask', 'taskFollowups', 'otherFollowups', 'taskRelatedCoupons', 'notices', 'currentTab')
        );

        return JsonResponse::success('', compact('html'));
    }
}
