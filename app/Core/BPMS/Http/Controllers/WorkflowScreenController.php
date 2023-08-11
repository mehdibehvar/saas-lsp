<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Validators\TaskValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Enums\SurveyItemType;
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
        $relatedWorkflow = Workflow::query()
            ->where('type', '=', $workflow->type)
            ->select('name_fa', 'id')->pluck('name_fa', 'id')
            ->toArray();
        $workflow->load([
            'states.tasks.followups', 'states.tasks.owner',
            'variables', 'states', 'states.tasks.user',
            'states.tasks.entity', 'states.tasks' => function ($query) use ($searchKey) {
                $query->when($searchKey, function (Builder $query) use ($searchKey) {
                    $query->where('full_name', 'LIKE', "%$searchKey%")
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

    public function updateForm(Workflow $workflow, Request $request)
    {
        $currentUser = UserService::user();
        $user = User::query()->find($request->get('user'));
        $html = WebResponse::viewRender(
            'modules.bpms.workflow.screen-partials._task-form',
            compact('workflow', 'user', 'currentUser')
        );

        return JsonResponse::success('', compact('html'));
    }

    public function createOrUpdateTask(Workflow $workflow, Task $task, Request $request)
    {
        $validator = TaskValidator::validateOrFail($request->all());
        $data = $validator->only([
            'priority', 'variable_values', 'next_followup_date',
            'description', 'entity_type', 'entity_id', 'state',
            'owner', 'full_name', 'mobile', 'email',
        ]);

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
        $task->created_by = UserService::userId();
        $task->entity_type = $data['entity_type'];
        $task->entity_id = $data['entity_id'];
        $task->owner_id = $data['owner'] ?? UserService::userId();
        $task->state_id = $state->id;
        $task->current_state_position = $state->position;
        $task->user_id = $user?->id;
        $task->full_name = $data['full_name'];
        $task->mobile = $data['mobile'];
        $task->email = $data['email'] ?? null;
        $task->description = $data['description'] ?? '';
        $task->priority = $data['priority'] ?? TaskPriority::Medium;
        $task->variable_values = $data['variable_values'];
        $task->next_followup_date = $data['next_followup_date'];
        $task->must_done_at = now()->addSeconds($workflow->max_duration);
        $task->save();

        return JsonResponse::success('تسک با موفقیت ذخیره شد.');
    }

    public function getTaskModal(Workflow $workflow, Task $task, Request $request)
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
                    ->orWhere('email', '=', $task->email)
                    ->orWhere('user_id', '=', $task->user_id);
            })
            ->orderByDesc('created_at')
            ->get();
        $taskFollowups = $followups->where('task_id', '=', $task->id)->merge($task->user->enrollments);
        $otherFollowups = $followups->where('task_id', '!=', $task->id);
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
            ->where('source', '=', 'task:'.$task->id)
            ->latest()
            ->get();

        $html = WebResponse::viewRender(
            'modules.bpms.workflow.task-modal._modal',
            compact('task', 'workflow', 'nextTask', 'taskFollowups', 'otherFollowups', 'taskRelatedCoupons', 'notices', 'currentTab')
        );

        return JsonResponse::success('', compact('html'));
    }
}
