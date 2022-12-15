<?php

namespace Modules\BPM\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\DTOs\MyTasksDTO;
use Modules\BPM\DTOs\TransferTasksDTO;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;
use Modules\BPM\Http\Filters\TasksFilter;
use Modules\BPM\Http\Filters\TransferTasksFilter;
use Modules\BPM\Processors\TransferTasksProcessor;
use Modules\BPM\Validators\Tasks\TransferTasksValidator;
use Modules\BPM\Validators\Tasks\UpdateTaskValidator;
use Modules\BPM\Validators\Workflow\VarValidator;

class TaskController extends Controller
{
    public function myTasks(Request $request)
    {
        $currentUser = UserService::user();
        $tasksFilter = new TasksFilter();

        $tasksFilter->applyWorkflowAndWorkflowState($request->get('workflow_state'))
            ->user($currentUser)
            ->orderBy('created_at')
            ->showTasks(true, $currentUser->isAManager())
            ->search($request->get('s'))
            ->product($request->get('product_id'))
            ->failureReason($request->get('failure_reason'))
            ->source($request->get('source'))
            ->owner($request->get('owner'), $currentUser->isAManager());

        $myTasksDTO = new MyTasksDTO($tasksFilter);

        return WebResponse::appView('module.bpm.tasks.list', compact('myTasksDTO'));
    }

    public function transferTasks(Request $request)
    {
        $transferTasksValidation = TransferTasksValidator::validateOrFail($request->all());
        $transferTasksDTO = TransferTasksDTO::fromRequest($transferTasksValidation->all());

        try {

            $transferTasksProcessor = new TransferTasksProcessor($transferTasksDTO);
            $transferTasksProcessor->transfer();

        } catch (\Exception $exception) {
            return JsonResponse::forbidden($exception->getMessage());
        }

        return JsonResponse::success(sprintf("%s تسک منتقل شد", $transferTasksProcessor->transferredTasksCount()));
    }

    public function update(Request $request, Task $task)
    {
        $updateTaskValidator = UpdateTaskValidator::validateOrFail($request->all());

        $oldTask = Task::findOldTask($task, $updateTaskValidator->get('mobile'), $updateTaskValidator->get('email'));
        if ($oldTask instanceof Task) {
            return JsonResponse::forbidden("قبلا تسکی با موبایل یا ایمیل مشابه در سیستم ثبت شده و {$oldTask->owner->display_name} پیگیرشه. باهاش هماهنگ باش.");
        }

        $updatedTask = $task->update([
            'owner_id' => $updateTaskValidator->get('owner_id'),
            'next_action_date' => $updateTaskValidator->get('next_action_date'),
            'priority' => $updateTaskValidator->get('priority'),
            'full_name' => $updateTaskValidator->get('full_name'),
            'mobile' => $updateTaskValidator->get('mobile'),
            'email' => $updateTaskValidator->get('email'),
        ]);

        if (!$updatedTask) {
            return JsonResponse::unprocessableEntity('تسک بروزرسانی نشد');
        }

        return JsonResponse::success('تسک بروزرسانی شد');
    }

    public function delete(Request $request, Task $task)
    {
        $check = $request->get('check', 0);
        if (!$check) {
            return ResponseFactory::json('تیک تایید را بزنید', 400);
        }

        $task->delete();

        return ResponseFactory::json('حذف شد');
    }

    public function saveVars(Request $request, Task $task)
    {
        $workflowVars = $task->workflow->vars;
        $submittedVars = $request->except(['_method', '_token']);

        $vars = VarValidator::fromWorkflowVars($workflowVars);

        foreach ($submittedVars as $varName => $varValue) {
            if (!$vars->matchesValidation($varName, $varValue)) {
                return $vars->errors();
            }

            $task->addVar($varName, $varValue);
        }

        return $task->save();
    }
}
