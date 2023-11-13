<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Http\Resources\TaskFormTransformer;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class TaskModalController
{
    public function getModal(Task $task, Request $request)
    {
        $currentTab = $request->get('tab');
        $workflow = $task->workflow;
        $workflow->load(['states', 'variables']);
        $taskPriority = TaskPriority::cases();
        $successProbability = SuccessProbability::cases();
        $followupChannels = FollowupChannel::cases();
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
                $query->relatedTask($task);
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
                $query->relatedTask($task);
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

        $userTasks = Task::relatedTask($task)
            ->withCount(['followups'])
            ->with(['user', 'owner', 'entity', 'state', 'workflow'])
            ->where('id', '!=', $task->id)
            ->orderByDesc('priority')
            ->orderByDesc('next_followup_date')
            ->get();
        $finalStates = $workflow->states
            ->whereIn('position', StatePosition::finals())
            ->pluck('id')->toArray();
        $userFinalTasks = $userTasks->whereIn('state_id', $finalStates);
        $userOpenTasks = $userTasks->whereNotIn('id', $userFinalTasks->pluck('id')->toArray());
        $taskInfo = TaskFormTransformer::create($request, $task);

        $userHaveMinAccessSupervisor = has_min_access(RoleLevel::Supervisor, 'bpms');
        $html = WebResponse::viewRender(
            'modules.bpms.followup-modal._index',
            compact(
                'taskFollowups', 'otherFollowups', 'taskRelatedCoupons',
                'userHaveMinAccessSupervisor', 'userOpenTasks', 'userFinalTasks',
                'notices', 'currentTab', 'enrollments', 'taskPriority',
                'task', 'workflow', 'nextTask', 'successProbability',
                'followupChannels', 'taskInfo',
            )
        );

        return JsonResponse::success('', compact('html'));
    }
}
