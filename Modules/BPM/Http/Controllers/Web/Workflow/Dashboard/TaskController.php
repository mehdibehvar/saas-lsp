<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Dashboard;

use App\Utilities\DateTime;
use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\DTOs\NewTaskDTO;
use Modules\BPM\DTOs\UserInfo;
use Modules\BPM\Entities\SubTask;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\FailureReason;
use Modules\BPM\Enums\Source;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;
use Modules\BPM\Http\Filters\TasksFilter;
use Modules\BPM\Validators\Tasks\CreateConsultTasksValidator;
use Modules\BPM\Validators\Tasks\CreateSaleTasksValidator;
use Modules\BPM\Validators\Tasks\EditTasksValidator;
use Modules\BPM\Validators\Tasks\NewTaskActionValidator;
use Modules\BPM\Validators\Tasks\TransferTasksValidator;
use Modules\BPM\Validators\VarValidator;
use Modules\Product\Entities\Product;
use Modules\User\Entities\User;
use Services\User\UserService;

class TaskController extends Controller
{
    public function __construct(private UserService $userService, private Enrollment $enrollment, private Product $product, private User $user)
    {
//        $this->userService->canWithForbiddenPage(['use_crm', 'manage_orders', 'manage_events', 'teacher', 'mentor']);
    }

    public function myTasks(Request $request)
    {
        $tasksFilter = new TasksFilter();

        $showAll = ($request->get('all') == 1);
        $currentUser = $this->userService->user();
        $isManager = $currentUser->hasRole(['administrator', 'marketing_manager', 'marketing_agent', 'education_manager']);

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
            ->showTasks($showAll, $isManager)
            ->search($request->get('s'))
            ->product($request->get('product_id'))
            ->failureReason($request->get('failure_reason'))
            ->source($request->get('source'))
            ->owner($request->get('owner'), $isManager);

        $clonedQuery = $tasksFilter->cloneQuery();
        $tasks = $tasksFilter->paginate(20);
        $saleWorkflow = Workflow::find(1);
        $wonTasksStat = $clonedQuery->selectRaw('count(*) total,sum(income) sumIncome')
            ->where('workflow_id', $saleWorkflow->id)
            ->where('workflow_state_id', $saleWorkflow->states()->where('position_status', WorkflowStatePositionStatusType::FINAL_SUCCESS)->first()->id)
            ->first();

        $crmUsers = $this->user::getCrmUsers();
        $sources = Task::select('source')->distinct()->pluck('source')->toArray();
        $owners = $this->user::whereIn('id', Task::select('owner_id')->distinct()->pluck('owner_id')->toArray())->get();
        $products = Product::courses()->get();
        $workflows = Workflow::all();

        return ResponseFactory::theme('app.customers.workflow.my-tasks.index', compact('tasks', 'wonTasksStat', 'products', 'crmUsers', 'sources', 'owners', 'workflows'));
    }

    public function newTaskAction(Request $request)
    {
        $newTaskActionValidation = NewTaskActionValidator::fromRequest($request->all());
        if ($newTaskActionValidation->hasErrors()) {
            return $newTaskActionValidation->errors();
        }

        $creator = $this->userService->user();
        $userinfo = new UserInfo($newTaskActionValidation->get('fullname'), $newTaskActionValidation->get('mobile'), $newTaskActionValidation->get('email'));
        $actionType = $newTaskActionValidation->get('actionType') ? ActionType::from($request->get('actionType')) : '';
        $productId = $newTaskActionValidation->get('product_ids')[0] ?? null;
        $saleWorkflow = Workflow::sale();
        $oldTask = Task::alreadyExists($newTaskActionValidation->get('product_id'), $userinfo, $saleWorkflow);
        if ($oldTask instanceof Task)
            return ResponseFactory::json("قبلا یک تسک مشابه ({$oldTask->full_name}:{$oldTask->product->title_short}) در سیستم ثبت شده و {$oldTask->owner->display_name} پیگیرشه. باهاش هماهنگ باش", 403);


        $newTaskDTO = new NewTaskDTO();
        $newTaskDTO->workflow = $saleWorkflow;
        $newTaskDTO->source = Source::MANUAL;
        $newTaskDTO->creatorId = $creator->id;
        $newTaskDTO->owner = $newTaskActionValidation->get('owner');
        $newTaskDTO->productId = $productId;
        $newTaskDTO->userInfo = $userinfo;
        $newTaskDTO->workflowState = $saleWorkflow->states()->where('position_status', WorkflowStatePositionStatusType::START)->first();
        $task = Task::new($newTaskDTO);

        $task->description = 'ثبت دستی (ورودی ' . $actionType->toPersian() . ') توسط ' . $creator->display_name;
        if (!$newTaskActionValidation->get('need_tracking')) {
            $task->fail(FailureReason::from($newTaskActionValidation->get('failure_reason')));
        }
        $task->save();

        $action = SubTask::new($task, $actionType, $creator->id, $newTaskActionValidation->get('result'), Carbon::parse($newTaskActionValidation->get('next_action_date')));
        $action->save();

        // TODO: Must Delete
        // ActionLog::save_visit_log(null,"Task{$task->id}Creation {$mobile}|{$email} by-" . AuthService::user_id());

        return ResponseFactory::json('ثبت شد');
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
        $this->userService->canWithForbiddenPage(['administrator', 'marketing_agent', 'marketing_manager']);

        $check = $request->get('check', 0);
        if (!$check) {
            return ResponseFactory::json('تیک تایید را بزنید', 400);
        }

        $task->delete();

        return ResponseFactory::json('حذف شد');
    }

    public function edit(Request $request, Task $task)
    {
        $editTasksValidation = EditTasksValidator::fromRequest($request->all());
        if ($editTasksValidation->hasErrors()) {
            return $editTasksValidation->errors();
        }
        $mobile = $editTasksValidation->get('mobile');
        $email = $editTasksValidation->get('email');

        $oldTask = Task::findOldTask($task, $mobile, $email);
        if ($oldTask instanceof Task) {
            return ResponseFactory::json("قبلا تسکی با موبایل یا ایمیل مشابه در سیستم ثبت شده و {$oldTask->owner->display_name} پیگیرشه. باهاش هماهنگ باش.", 403);
        }

        $task->owner_id = $editTasksValidation->get('owner');
        $task->full_name = $editTasksValidation->get('fullname');
        $task->priority = $editTasksValidation->get('priority');
        $task->mobile = $mobile;
        $task->email = $email;
        $task->description = $editTasksValidation->get('description');
        $task->next_action_date = Carbon::parse($editTasksValidation->get('next_action_date'));
        $task->save();

        // TODO: Must Delete
        // ActionLog::save_visit_log(null,"TaskEdit {$mobile}|{$email} by-" . AuthService::user_id());

        return ResponseFactory::json('ویرایش شد');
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
