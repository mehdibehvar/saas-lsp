<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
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
        $task->setData($workflow, $data, UserService::user())->save();

        return JsonResponse::success('تسک با موفقیت ذخیره شد.');
    }
}
