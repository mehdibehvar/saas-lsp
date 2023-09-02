<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class WorkflowScreenController
{
    public function toScreen(Request $request)
    {
        $type = $request->get('type');
        $workflow = Workflow::query()
            ->where('type', '=', $type)
            ->latest()->first();
        if (!$workflow) {
            return WebResponse::redirectFailed('bpms.workflow.list', "فرایندی از نوع $type یافت نشد!");
        }

        return WebResponse::redirectWithParameter(
            'bpms.workflow.screen',
            ['workflow' => $workflow->id]
        );
    }

    public function screen(Workflow $workflow, Request $request)
    {
        $currentUser = UserService::user();
        $searchKey = $request->get('s');
        $filter = $request->get('filter');
        $filterMap = [
            'today' => [now()->subDay()->startOfDay(), now()->addDay()->endOfDay()],
            'tomorrow' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
            'current_week' => [now()->startOfWeek(), now()->endOfWeek()],
            'next_week' => [now()->addWeek()->startOfWeek(), now()->addWeek()->endOfWeek()],
            'next_month' => [now()->addMonth()->startOfMonth(), now()->addMonth()->endOfMonth()],
            'delayed_to_a_week' => [now()->subWeek()->startOfDay(), now()->endOfDay()],
            'delayed_to_a_month' => [now()->subMonth()->startOfDay(), now()->endOfDay()],
            'delayed_for_more_than_a_month' => [now()->subYears(10)->startOfDay(), now()->endOfDay()],
        ];
        $relatedWorkflow = Workflow::query()
            ->where('type', '=', $workflow->type)
            ->select('name_fa', 'id')->pluck('name_fa', 'id')
            ->toArray();
        $workflow
            ->loadCount([
                'tasks' => function ($query) use ($searchKey, $filterMap, $filter) {
                    $query
                        ->whereBetween('next_followup_date', $filterMap[$filter] ?? $filterMap['today'])
                        ->when(str_contains($filter, 'delayed'), function (Builder $query) {
                            $query->where(function (Builder $query) {
                                $query->whereDate('next_followup_date', '<', now())
                                    ->orWhereNull('next_followup_date');
                            });
                        })
                        ->when($searchKey, function (Builder $query) use ($searchKey) {
                            $query->where('full_name', 'LIKE', "%$searchKey%")
                                ->orWhereHas('owner', function (Builder $query) use ($searchKey) {
                                    $query->where('display_name', 'LIKE', "%$searchKey%");
                                });
                        });
                }
            ])
            ->load([
                'variables', 'states', 'states.tasks.user',
                'states.tasks.entity', 'states.tasks.owner',
                'states.tasks' => function ($query) use ($searchKey, $filterMap, $filter) {
                    $query
                        ->withCount('followups')
                        ->whereBetween('next_followup_date', $filterMap[$filter] ?? $filterMap['today'])
                        ->when(str_contains($filter, 'delayed'), function (Builder $query) {
                            $query->where(function (Builder $query) {
                                $query->whereDate('next_followup_date', '<', now())
                                    ->orWhereNull('next_followup_date');
                            });
                        })
                        ->when($searchKey, function (Builder $query) use ($searchKey) {
                            $query
                                ->where('user_id', '=', $searchKey)
                                ->orWhere('email', 'LIKE', "%$searchKey%")
                                ->orWhere('mobile', 'LIKE', "%$searchKey%")
                                ->orWhere('full_name', 'LIKE', "%$searchKey%")
                                ->orWhereHas('owner', function (Builder $query) use ($searchKey) {
                                    $query->where('display_name', 'LIKE', "%$searchKey%");
                                });
                        });
                },
            ]);

        return WebResponse::view(
            'modules.bpms.workflow.screen',
            compact('currentUser', 'workflow', 'relatedWorkflow')
        );
    }

    public function getModal(Workflow $workflow, Task $task, Request $request)
    {
        $currentTab = $request->get('tab');
        $workflow->load('states');
        $task->load(['state', 'user', 'user.enrollments', 'user.enrollments.entity']);
        $nextTask = $workflow->tasks()
            ->where('id', '!=', $task->id)
            ->where('next_followup_date', '>', $task->next_followup_date)
            ->orderBy('next_followup_date')
            ->first();

        $followups = Followup::query()
            ->with('task', 'task.entity', 'task.user', 'task.owner')
            ->whereHas('task', function (Builder $query) use ($task) {
                $query->where('mobile', '=', $task->mobile)
                    ->where('email', '=', $task->email)
                    ->where('user_id', '=', $task->user_id);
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
                $query->where('mobile', '=', $task->mobile)
                    ->orWhere('email', '=', $task->email)
                    ->orWhere('user_id', '=', $task->user_id);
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
