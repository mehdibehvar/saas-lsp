<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Http\Resources\TaskFormTransformer;
use App\Core\BPMS\Services\FollowupManager\FollowupManager;
use App\Core\BPMS\Services\FollowupManager\FollowupManagerTransformer;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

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

        $followupManager = FollowupManagerTransformer::make($request, new FollowupManager($task));
        $nextTask = $workflow->tasks()
            ->where('id', '!=', $task->id)
            ->where('owner_id', '=', $task->owner_id)
            ->when(
                $task->next_followup_date,
                function (Builder $query) use ($task) {
                    $query->moreThanDate($task->next_followup_date);
                },
            )->when(
                !$task->next_followup_date && $task->last_followup_date,
                function (Builder $query) use ($task) {
                    $query->moreThanDate($task->last_followup_date);
                }
            )
            ->orderBy('next_followup_date')
            ->first();

        $userTasks = Task::relatedTask($task->user_id, $task->mobile, $task->email)
            ->withCount(['followups'])
            ->with(['user', 'owner', 'entity', 'state', 'workflow'])
            ->where('id', '!=', $task->id)
            ->orderByDesc('priority')
            ->orderBy('next_followup_date')
            ->get();
        $finalStates = $workflow->states
            ->whereIn('position', StatePosition::finals())
            ->pluck('id')->toArray();
        $userFinalTasks = $userTasks->whereIn('state_id', $finalStates);
        $userOpenTasks = $userTasks->whereNotIn('id', $userFinalTasks->pluck('id')->toArray());
        $taskInfo = TaskFormTransformer::make($request, $task);

        $userHaveMinAccessSupervisor = has_min_access(RoleLevel::Supervisor, 'bpms');
        $html = WebResponse::viewRender(
            'modules.bpms.followup-modal._index',
            compact(
                'userHaveMinAccessSupervisor', 'userOpenTasks', 'userFinalTasks',
                'currentTab', 'taskPriority', 'task', 'workflow', 'successProbability',
                'followupChannels', 'taskInfo', 'followupManager', 'nextTask',
            )
        );

        return JsonResponse::success('', compact('html'));
    }
}
