<?php

namespace App\Core\BPMS\Shared\Http\Controllers;

use App\Core\BPMS\Shared\DTOs\MyTasksDTO;
use App\Core\BPMS\Shared\DTOs\TransferTasksDTO;
use App\Core\BPMS\Shared\Entities\Task;
use App\Core\BPMS\Shared\Entities\Workflow\Workflow;
use App\Core\BPMS\Shared\Entities\Workflow\WorkflowState;
use App\Core\BPMS\Shared\Enums\Source;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Contracts\Exceptions\BusinessException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use App\Core\BPMS\Shared\Enums\WorkflowStatePositionStatusType;
use App\Core\BPMS\Shared\Exception\Business\TaskApplicationException;
use App\Core\BPMS\Shared\Http\Filters\TasksFilter;
use App\Core\BPMS\Shared\Processors\TransferTasksProcessor;
use App\Core\BPMS\Shared\Validators\Tasks\CreateTaskValidator;
use App\Core\BPMS\Shared\Validators\Tasks\TransferTasksValidator;
use App\Core\BPMS\Shared\Validators\Tasks\UpdateTaskValidator;
use App\Core\BPMS\Shared\Validators\Workflow\VarValidator;

class TaskController extends Controller
{
    public function myTasks(Request $request)
    {
        try {
            $workflows = null;
            if ($request->has('type')) {
                $workflows = Workflow::where('type', $request->get('type'))->get();
            }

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
                ->workflowIn($workflows?->pluck('id')->toArray())
                ->owner($request->get('owner'), $currentUser->isAManager());

            $myTasksDTO = new MyTasksDTO($tasksFilter);
        } catch (TaskApplicationException $exception) {
            return WebResponse::redirect('bpms.workflow.add-form', ['type' => $request->get('type')]);
        }

        return WebResponse::view('modules.bpms.tasks.list', compact('myTasksDTO', 'workflows'));
    }

    public function create(Request $request)
    {
        $createTaskValidator = CreateTaskValidator::validateOrFail($request->all());

        try {
            if (!$request->has('type')) {
                return JsonResponse::unprocessableEntity('نوع باید مشخص شود');
            }

            $workflow = Workflow::find($request->get('workflow'));
            $workflowPositionStatus = $workflow?->states()->where('position_status', WorkflowStatePositionStatusType::START->value)->first();
            if(is_null($workflowPositionStatus)){
                return JsonResponse::unprocessableEntity('فرایند مراحلی ندارد');
            }
            $creator = UserService::user();
            $owner = UserService::find($createTaskValidator->get('owner_id'));
            $user = UserService::findByMobileAndEmail($createTaskValidator->get('mobile'), $createTaskValidator->get('email'));
            if (!$user) {
                throw UserApplicationException::userDoesNotExist();
            }

            $oldTask = Task::alreadyExists($createTaskValidator->get('product_id'), $user, $workflow);
            if ($oldTask) {
                throw TaskApplicationException::theSameTaskAlreadyExists($oldTask);
            }

            $deadline = is_null($createTaskValidator->get('deadline')) ? null : Carbon::parse($createTaskValidator->get('deadline'));
            Task::new($user, Source::Manual, $createTaskValidator->get('product_id'), $owner->id, $creator->id, $workflow, $workflowPositionStatus, $deadline)->save();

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
                'description' => $updateTaskValidator->get('description'),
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

        //If there is any actions before changing to new workflow state
        $task->runTaskWorkflowStateActions();

        $task->current_state_deadline = $workflowState->timeout;
        $task->addSwitchStateLog([
            'source_id' => $task->workflow_state_id,
            'to_id' => $workflowState->id,
            'next_state_timeout' => Carbon::now()->addSeconds($workflowState->timeout)->format('Y-m-d H:i:s'),
        ]);

        $task->save();

        //If there is any actions after changing to new workflow state
        $task->runTaskWorkflowStateActions();

        return JsonResponse::success(sprintf("وضعیت %s به %s تغییر پیدا کرد.", $task->workflow->name_fa, $workflowState->name_fa));
    }
}
