<?php

namespace Modules\BPM\Http\Controllers\Workflow;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use App\Utilities\ResponseFactory;
use Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\DTOs\MyTasksDTO;
use Modules\BPM\DTOs\UserInfo;
use Modules\BPM\Entities\SubTask;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Enums\EntranceChannelType;
use Modules\BPM\Enums\FailureReason;
use Modules\BPM\Enums\Source;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;
use Modules\BPM\Http\Filters\TasksFilter;
use Modules\BPM\Validators\Tasks\NewTaskActionValidator;
use Modules\BPM\Validators\Tasks\TransferTasksValidator;
use Modules\BPM\Validators\Tasks\UpdateTaskValidator;
use Modules\BPM\Validators\VarValidator;

class TaskController extends Controller
{
    public function myTasks(Request $request)
    {
        $currentUser = UserService::user();

        $tasksFilter = new TasksFilter();

        $showAll = ($request->get('all') == 1);
        $orderBy = $showAll ? 'created_at' : 'next_action_date';

        if ($request->get('orderby'))
            $orderBy = $request->get('orderby');

        # workflow & state filter
        if (str_contains($request->get('workflow_state') ?? '', ':')) {
            [$workflowId, $workflowStateId] = explode(':', $request->get('workflow_state'));
            $tasksFilter->workflow($workflowId)->workflowState($workflowStateId);
        }

        $tasksFilter->user($currentUser)
            ->orderBy($orderBy)
            ->showTasks($showAll, $currentUser->isAManager())
            ->search($request->get('s'))
            ->product($request->get('product_id'))
            ->failureReason($request->get('failure_reason'))
            ->source($request->get('source'))
            ->owner($request->get('owner'), $currentUser->isAManager());

        $myTasksDTO = new MyTasksDTO($tasksFilter);

        return WebResponse::appView('module.bpm.tasks.list', compact('myTasksDTO'));
    }

    public function addSubTask(Request $request)
    {
        $addSubTaskValidator = NewTaskActionValidator::validateOrFail($request->all());

        /** @var User $creator */
        $creator = UserService::user();
        $user = UserService::findByMobileAndEmail($addSubTaskValidator->get('mobile'), $addSubTaskValidator->get('email'));

        $entranceChannelType = EntranceChannelType::from($addSubTaskValidator->get('entrance_channel_type'));
        $saleWorkflow = Workflow::sale();
        $productId = $addSubTaskValidator->get('product_id')[0];

        $oldTask = Task::alreadyExists($productId, $user, $saleWorkflow);
        if ($oldTask) {
            return JsonResponse::forbidden(sprintf("قبلا یک تسک مشابه (%s:%s) در سیستم ثبت شده و (%s) پیگیرشه، باهاش هماهنگ باش.", $oldTask->full_name, $oldTask->product->title_short, $oldTask->owner->display_name));
        }

        $task = Task::new(
            $user,
            Source::Manual,
            $productId,
            $creator->id,
            $addSubTaskValidator->get('owner_id'),
            $saleWorkflow,
            $saleWorkflow->states()->where('position_status', WorkflowStatePositionStatusType::START)->first()
        );

        $task->description = sprintf("ثبت دستی (ورودی %s) توسط %s", $creator->real_name, $entranceChannelType->toPersian());
        if (!$addSubTaskValidator->get('need_tracking')) {
            $task->fail(FailureReason::from($addSubTaskValidator->get('failure_reason')));
        }
        $task->save();

        SubTask::new(
            $task,
            $entranceChannelType,
            $creator->id,
            $addSubTaskValidator->get('result'),
            $addSubTaskValidator->get('next_action_date')
        )->save();

        return JsonResponse::success('ثبت شد');
    }

    public function transferTasks(Request $request)
    {
        $transferTasksValidation = TransferTasksValidator::fromRequest($request->all());
        if ($transferTasksValidation->hasErrors()) {
            return $transferTasksValidation->errors();
        }

        $workflow = $transferTasksValidation->get('workflow');
        $fromOwner = $transferTasksValidation->get('from_owner');
        $startDate = $transferTasksValidation->get('start_date');
        $endDate = $transferTasksValidation->get('end_date');
        $toOwner = $transferTasksValidation->get('to_owner');

        if ($workflow == 'all') {
            $sale = Workflow::find(1);
            $saleStartStatusPosition = WorkflowState::where('workflow_id', $sale->id)->where('position_status', WorkflowStatePositionStatusType::START)->pluck('id')->toArray();
            $saleMiddleStatusPosition = WorkflowState::where('workflow_id', $sale->id)->where('position_status', WorkflowStatePositionStatusType::MIDDLE)->pluck('id')->toArray();
            $saleTasks = Task::where('workflow_id', $sale->id)->whereIn('workflow_state_id', array_merge($saleStartStatusPosition, $saleMiddleStatusPosition))
                ->where('owner_id', $fromOwner)->where('next_action_date', '>', $startDate)->where('next_action_date', '<=', $endDate)->get();

            $nonSaleStatusPositions = WorkflowState::where('workflow_id', '!=', $sale->id)->where('position_status', WorkflowStatePositionStatusType::START)->pluck('id')->toArray();
            $otherTasks = Task::where('workflow_id', '!=', $sale->id)->whereIn('workflow_state_id', $nonSaleStatusPositions)
                ->where('owner_id', $fromOwner)->where('next_action_date', '>', $startDate)->where('next_action_date', '<=', $endDate)->get();
            $tasks = $saleTasks->concat($otherTasks);
        } else {
            $positionStatuses = WorkflowState::whereIn('position_status', [WorkflowStatePositionStatusType::START, WorkflowStatePositionStatusType::MIDDLE])->pluck('id')->toArray();

            $tasks = Task::where('workflow_id', Workflow::find($workflow)->id)
                ->whereIn('workflow_state_id', $positionStatuses)
                ->where('owner_id', $fromOwner)
                ->where('next_action_date', '>', $startDate)->where('next_action_date', '<=', $endDate)->get();
        }

        foreach ($tasks as $task) {
            if ($toOwner == 'callcenters') {
                $new_owner_id = Task::recommendProperOwnerId();
            } else {
                $new_owner_id = $toOwner;
            }
            $task->owner_id = $new_owner_id;
            $task->save();
        }


        return ResponseFactory::json($tasks->count() . " تسک منتقل شد ");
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
