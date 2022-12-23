<?php

namespace Modules\BPM\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Core\Contracts\Exceptions\BusinessException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\DTOs\MyTasksDTO;
use Modules\BPM\DTOs\TransferTasksDTO;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Enums\Source;
use Modules\BPM\Enums\WorkflowStateEventType;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;
use Modules\BPM\Exception\Business\TaskApplicationException;
use Modules\BPM\Http\Filters\TasksFilter;
use Modules\BPM\Listeners\ActionDispatcher;
use Modules\BPM\Processors\TransferTasksProcessor;
use Modules\BPM\Validators\Tasks\CreateTaskValidator;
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
            ->orderBy($request->get('order-by') ?? 'created_at')
            ->showTasks($request->has('all'), $currentUser->isAManager())
            ->search($request->get('s'))
            ->product($request->get('product_id'))
            ->failureReason($request->get('failure_reason'))
            ->source($request->get('source'))
            ->owner($request->get('owner'), $currentUser->isAManager());

        $myTasksDTO = new MyTasksDTO($tasksFilter);

        return WebResponse::appView('module.bpm.tasks.list', compact('myTasksDTO'));
    }

    public function create(Request $request)
    {
        $createTaskValidator = CreateTaskValidator::validateOrFail($request->all());

        try {
            $saleWorkflow = Workflow::find(1);
            $startSalePositionStatus = $saleWorkflow->states()->where('position_status', WorkflowStatePositionStatusType::START->value)->first();

            $creator = UserService::user();
            $owner = UserService::find($createTaskValidator->get('owner_id'));
            $user = UserService::findByMobileAndEmail($createTaskValidator->get('mobile'), $createTaskValidator->get('email'));
            if (!$user) {
                throw UserApplicationException::userDoesNotExist();
            }

            $oldTask = Task::alreadyExists($createTaskValidator->get('product_id'), $user, $saleWorkflow);
            if ($oldTask) {
                throw TaskApplicationException::theSameTaskAlreadyExists($oldTask);
            }

            $deadline = is_null($createTaskValidator->get('deadline')) ?: Carbon::parse($createTaskValidator->get('deadline'));
            Task::new($user, Source::Manual, $createTaskValidator->get('product_id'), $owner->id, $creator->id, $saleWorkflow, $startSalePositionStatus, $deadline);

        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('ایجاد شد');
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

        try {
            $oldTask = Task::findOldTask($task, $updateTaskValidator->get('mobile'), $updateTaskValidator->get('email'));
            if ($oldTask instanceof Task) {
                throw TaskApplicationException::theSameTaskAlreadyExists($oldTask);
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
                throw TaskApplicationException::couldNotUpdateTheTask();
            }

        } catch (BusinessException $exception) {
            return JsonResponse::forbidden($exception);
        }

        return JsonResponse::success('تسک بروزرسانی شد');
    }

    public function delete(Request $request, Task $task)
    {
        if (!$request->get('check', 0)) {
            return JsonResponse::unprocessableEntity('تیک تایید را بزنید');
        }

        $task->delete();

        return JsonResponse::success('حذف شد');
    }

    public function saveVars(Request $request, Task $task)
    {
        $workflowVars = $task->workflow->vars;
        $submittedVars = $request->except(['_method', '_token']);

        $vars = VarValidator::fromWorkflowVars($workflowVars);

        try {
            foreach ($submittedVars as $varName => $varValue) {
                if (!$vars->matchesValidation($varName, $varValue)) {
                    return $vars->errors();
                }

                $task->addVar($varName, $varValue);
            }

            $task->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('متغیرهای اضافه شدند');
    }

    public function changeTaskState(Request $request, Task $task, WorkflowState $workflowState)
    {
        if ($workflowState->id == $task->workflow_state_id) {
            return JsonResponse::forbidden('تسک از قبل در این وضعیت میباشد');
        }

        $task->changeStateTo($workflowState);

        if ($task->isNextState($workflowState)) {
            $task->deferDeadline(Carbon::now()->addSeconds($workflowState->timeout));
        } else {
            $task->subDeadline(Carbon::now()->subSeconds($workflowState->timeout));
        }

        $this->runExitTaskAction($task);

        $task->current_state_deadline = $workflowState->timeout;
        $task->save();

        $this->runEntranceTaskAction($task);

        return JsonResponse::success(sprintf("وضعیت %s به %s تغییر پیدا کرد.", $task->workflow->name_fa, $workflowState->name_fa));
    }

    private function runExitTaskAction(Task $task)
    {
        $actions = $task->workflowState()->first()->actions;
        foreach ($actions as $action) {
            if ($action['event'] == WorkflowStateEventType::WhenTaskExitsFromTheCurrentState->value) {
                $job = new (WorkflowStateEventType::WhenTaskExitsFromTheCurrentState->jobClass())($task);

                $job::dispatch($task);
            }
        }
    }

    private function runEntranceTaskAction(Task $task)
    {
        $actions = $task->workflowState()->first()->actions;

        foreach ($actions as $action) {
            if ($action['event'] == WorkflowStateEventType::WhenTaskEntersToTheCurrentState->value) {
                $job = new (WorkflowStateEventType::WhenTaskEntersToTheCurrentState->jobClass());

                $job::dispatch($task);
            }
        }
    }
}
