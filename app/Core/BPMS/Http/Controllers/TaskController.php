<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Events\TaskUpdated;
use App\Core\BPMS\Utilities\TaskUtility;
use App\Core\BPMS\Validators\TaskValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TaskController
{
    public function updateTaskForm(Workflow $workflow, Request $request)
    {
        $currentUser = UserService::user();
        $taskPriority = TaskPriority::cases();
        $user = User::query()->find($request->get('user'));
        $html = WebResponse::viewRender(
            'modules.bpms.components._task-form',
            compact('workflow', 'user', 'currentUser', 'taskPriority')
        );

        return JsonResponse::success('', compact('html'));
    }

    public function getAvailableOwners(Workflow $workflow, Request $request)
    {
        $searchKey = $request->get('s');
        $allowedInitiators = $workflow->allowed_initiators;
        $allowedPositions = Position::query()
            ->whereIn('name_en', $allowedInitiators)
            ->pluck('id')
            ->toArray();

        $data = User::query()
            ->whereHas('employee', function (Builder $query) use ($allowedPositions) {
                $query->whereIn('position_id', $allowedPositions)
                    ->orWhere(function (Builder $query) use ($allowedPositions) {
                        foreach ($allowedPositions as $positionId) {
                            $query->orWhereJsonContains('other_positions', "$positionId");
                        }
                    });
            })
            ->search($searchKey)
            ->get(['id', 'display_name']);

        return JsonResponse::success('', compact('data'));
    }

    public function createOrUpdate(Workflow $workflow, Task $task, Request $request)
    {
        $updating = $task->exists;
        $beforeUpdate = clone $task;
        $validator = TaskValidator::validateOrFail($request->all());
        $currentUser = UserService::user();

        $user = TaskUtility::findUser(
            $validator->get('mobile'),
            $validator->get('email'),
            $validator->get('user')
        );
        $taskData = (new TaskDTO($validator->get('full_name'), $validator->get('mobile')))
            ->setEmail($validator->get('email'))
            ->setUserId($user?->id)
            ->setEntityType($validator->get('entity_type'))
            ->setEntityId($validator->get('entity_id'))
            ->setVariableValues($validator->get('variable_values'))
            ->setDescription($validator->get('description'))
            ->setState($validator->get('state'))
            ->setOwner($validator->get('owner'))
            ->setNextFollowupDate(Carbon::parse($validator->get('next_followup_date')))
            ->setPriority(TaskPriority::from($validator->get('priority')));

        if (!$updating) {
            $taskData->setCreatorId($currentUser->id);
        }

        $task->prepareTask($workflow, $taskData)->save();

        if ($updating) {
            event(new TaskUpdated($beforeUpdate, $task, $currentUser));
        }else {
            event(new CreatedTask($task, $currentUser));
        }

        return JsonResponse::success('تسک با موفقیت ذخیره شد.');
    }

    public function delete(Task $task)
    {
        $task->delete();

        return JsonResponse::success('تسک با موفقیت حذف شد.');
    }
}
