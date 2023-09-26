<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Events\TaskUpdated;
use App\Core\BPMS\Validators\TaskValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TaskController
{
    public function updateTaskForm(Workflow $workflow, Request $request)
    {
        $currentUser = UserService::user();
        $user = User::query()->find($request->get('user'));
        $html = WebResponse::viewRender(
            'modules.bpms.workflow.screen-partials._task-form',
            compact('workflow', 'user', 'currentUser')
        );

        return JsonResponse::success('', compact('html'));
    }

    public function getAvailableOwners(Workflow $workflow, Request $request)
    {
        $searchKey = $request->get('s');
        $allowedInitiators = $workflow->allowed_initiators;
        $allowedInitiators[] = 'platform_owner';

        $data = User::query()
            ->whereHas('employee', function (Builder $query) use ($allowedInitiators) {
                $query->whereHas('position', function (Builder $query) use ($allowedInitiators) {
                    $query->whereIn('name_en', $allowedInitiators);
                });
            })
            ->search($searchKey)
            ->get(['id', 'display_name']);

        return JsonResponse::success('', compact('data'));
    }

    public function createOrUpdateTask(Workflow $workflow, Task $task, Request $request)
    {
        $validator = TaskValidator::validateOrFail($request->all());
        $data = $validator->only([
            'priority', 'variable_values', 'next_followup_date',
            'description', 'entity_type', 'entity_id', 'state',
            'owner', 'full_name', 'mobile', 'email',
        ]);

        /* @var User $currentUser */
        $currentUser = UserService::user();

        /* @var User $user */
        $user = User::query()
            ->where('mobile', '=', $data['mobile'])
            ->when($data['email'] ?? false, function (Builder $query) use ($data) {
                $query->orWhere('mobile', '=', $data['email']);
            })
            ->first();

        /* @var WorkflowState $state */
        $state = WorkflowState::query()->find($data['state']);

        $task->workflow_id = $workflow->id;
        $task->created_by = $task->created_by ?? $currentUser->id;
        $task->entity_type = $data['entity_type'];
        $task->entity_id = $data['entity_id'];
        $task->owner_id = $data['owner'] ?? $currentUser->id;
        $task->state_id = $state->id;
        $task->current_state_position = $state->position;
        $task->user_id = $user?->id;
        $task->full_name = $data['full_name'];
        $task->mobile = $data['mobile'];
        $task->email = $data['email'] ?? null;
        $task->description = $data['description'] ?? '';
        $task->priority = $data['priority'] ?? TaskPriority::Medium;
        $task->variable_values = $data['variable_values'] ?? null;
        $task->next_followup_date = $data['next_followup_date'];
        $task->must_done_at = now()->addSeconds($workflow->max_duration);
        $task->save();

        event(new TaskUpdated($task, $data, $currentUser));

        return JsonResponse::success('تسک با موفقیت ذخیره شد.');
    }
}
