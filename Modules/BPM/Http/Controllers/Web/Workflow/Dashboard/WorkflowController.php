<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\Entities\Action;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\UserInfo;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\FailureReason;
use Modules\BPM\Enums\Source;
use Modules\BPM\Enums\TaskPriority;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;
use Modules\BPM\Http\Controllers\Workflow\Panel\AuthService;
use Modules\BPM\Http\Controllers\Workflow\Panel\Enrollment;
use Modules\BPM\Http\Controllers\Workflow\Panel\Pagination;
use Modules\BPM\Http\Controllers\Workflow\Panel\PaymentPlan;
use Modules\BPM\Http\Controllers\Workflow\Panel\Product;
use Modules\BPM\Http\Controllers\Workflow\Panel\ResponseFactory;
use Modules\BPM\Http\Controllers\Workflow\Panel\User;
use Modules\BPM\Http\Controllers\Workflow\Panel\UserRequest;
use Modules\BPM\Http\Controllers\Workflow\Panel\UserRequestType;
use Modules\BPM\Http\Controllers\Workflow\Panel\Validation;
use Services\User\UserAdapter;
use function Modules\BPM\Http\Controllers\Workflow\Panel\authorize;
use function Modules\BPM\Http\Controllers\Workflow\Panel\mb_strlen;
use function Modules\BPM\Http\Controllers\Workflow\Panel\strContains;
use function Modules\BPM\Http\Controllers\Workflow\Panel\to_english;
use function Modules\BPM\Http\Controllers\Workflow\Panel\to_persian;
use function Modules\BPM\Http\Controllers\Workflow\Panel\to_persian_date;

class WorkflowController extends Controller
{
    private const PER_PAGE = 15;

    private static function authorize()
    {
        authorize(['use_crm', 'manage_orders', 'manage_events', 'teacher', 'mentor']);
    }

    public function myTasks(Request $request)
    {
        self::authorize();
        $showAll = ($request->get('all') == 1);
        $pagesize = 20;
        $currentUser = UserAdapter::authenticatedUser();
        $orderby = $showAll ? 'created_at' : 'next_action_date';
        if ($request->get('orderby'))
            $orderby = $request->get('orderby');

        if ($orderby == 'next_action_date') {
            $query = Task::query()->orderBy('priority', 'asc')->orderBy($orderby, 'asc');
        } elseif ($orderby == 'left_next_action_date'){
            $notInFailedAndClosed = WorkflowState::whereIn('position_status', [WorkflowStatePositionStatusType::FINAL_FAILED, WorkflowStatePositionStatusType::FINAL_CLOSED, WorkflowStatePositionStatusType::FINAL_SUCCESS])->pluck('id')->toArray();
            $query = Task::query()
                ->whereNotIn('workflow_state_id', $notInFailedAndClosed)
                ->orderBy('next_action_date', 'asc')->orderBy('priority', 'desc');
        } else {
            $query = Task::query()->orderBy($orderby, 'desc');
        }


        $isManager = $currentUser->is('administrator', 'marketing_manager', 'marketing_agent', 'education_manager');
        if ($showAll) {
            // show all my tasks
            if (!$isManager)
                $query->where('owner_id', $currentUser->ID);
        } else {
            // just show open tasks here ...
            $query->where('owner_id', $currentUser->ID)->whereNull('workflow_final_status');
        }

        # workflow & state filter
        if (strContains($request->get('workflow_state') ?? '', ':')) {
            [$workflowId, $workflowStateId] = explode(':', $request->get('workflow_state'));
            $query->where('workflow_id', $workflowId)->where('workflow_state_id', $workflowStateId);
        }

        # search
        $keyword = $request->get('s');
        if ($keyword) {
            $query->where(function ($query) use ($keyword) {
                $query->orWhere('mobile', 'like', "%$keyword%")
                    ->orWhere('email', 'like', "%$keyword%")
                    ->orWhere('full_name', 'like', "%$keyword%")
                    ->orWhere('user_id', $keyword)
                    ->orWhere('description', 'like', "%$keyword%");
            });
        }

        # product
        $product_id = $request->get('product_id');
        if ($product_id)
            $query->where('product_id', $product_id);

        # failure reason
        $failure_reason = $request->get('failure_reason');
        if ($failure_reason)
            $query->where('failure_reason', FailureReason::from($failure_reason));

        # source filter
        if ($request->get('source'))
            $query->where('source', $request->get('source'));

        # owner filter
        if ($request->get('owner') && $isManager)
            $query->where('owner_id', $request->get('owner'));

        $clonedQuery = clone $query;
        $tasks = $query->paginate(self::PER_PAGE);

        $saleWorkflow = Workflow::find(1);
        $wonTasksStat = $clonedQuery->selectRaw('count(*) total,sum(income) sumIncome')
            ->where('workflow_id', $saleWorkflow->id)
            ->where('workflow_state_id', $saleWorkflow->states()->where('position_status', WorkflowStatePositionStatusType::FINAL_SUCCESS)->first()->id)
            ->first();

        $paginator = new Pagination($tasks->total(), $pagesize, $request->query->get('page') ?? 1);
        $crmUsers = User::getCrmUsers();
        $sources = Task::select('source')->distinct()->pluck('source')->toArray();
        $owners = User::whereIn('ID', Task::select('owner_id')->distinct()->pluck('owner_id')->toArray())->get();
        $products = Product::courses()->get();

        $workflows = Workflow::all();

        return ResponseFactory::view('app.customers.workflow.my-tasks.index', compact('tasks', 'wonTasksStat', 'products', 'paginator', 'crmUsers', 'sources', 'owners', 'workflows'));
    }

    public function newTaskAction(Request $request)
    {
        self::authorize();
        $actionType = $request->get('actionType') ? ActionType::from($request->get('actionType')) : '';
        $product_id = $request->get('product_ids')[0] ?? null;
        $creator = AuthService::user();
        $owner = $request->get('owner');
        $fullname = $request->get('fullname');
        $mobile = to_english($request->get('mobile'));
        $email = to_english($request->get('email'));
        $result = $request->get('result');
        $need_tracking = $request->get('need_tracking');
        $next_action_date = $request->get('next_action_date');
        $failure_reason = $request->get('failure_reason');

        if(!Validation::is_valid_mobile($mobile))
            return ResponseFactory::ajax('شماره همراه نامعتبر', 422);

        if (!$actionType instanceof ActionType)
            return ResponseFactory::ajax('شروع تماس نامعتبر است', 403);

        if (!$product_id)
            return ResponseFactory::ajax('دوره معتبر نیست', 403);

        if (!is_numeric($owner))
            return ResponseFactory::ajax('مسئول تسک معتبر نیست', 403);

        if (!Validation::is_valid_mobile($mobile))
            return ResponseFactory::ajax('موبایل نامعتبر است', 403);

        $userinfo = new UserInfo($fullname, $mobile, $email);
        $saleWorkflow = Workflow::sale();
        $oldTask = Task::alreadyExists($product_id, $userinfo, $saleWorkflow);
        if ($oldTask instanceof Task)
            return ResponseFactory::ajax("قبلا یک تسک مشابه ({$oldTask->full_name}:{$oldTask->product->title_short}) در سیستم ثبت شده و {$oldTask->owner->display_name} پیگیرشه. باهاش هماهنگ باش", 403);

        if (mb_strlen($result) < 10)
            return ResponseFactory::ajax('توضیحات باید حداقل 10 حرف باشد.', 403);

        if (is_null($need_tracking))
            return ResponseFactory::ajax('وضعیت پیگیری بعدی را مشخص نکرده اید', 403);

        if ($need_tracking) {
            if (!Validation::is_valid_date($next_action_date))
                return ResponseFactory::ajax('تاریخ پیگیری بعدی وارد شده نامعتبر است', 403);
            if (Carbon::now()->gt(Carbon::parse($next_action_date)))
                return ResponseFactory::ajax('تاریخ پیگیری بعدی در گذشته تنظیم شده است', 403);
        } else {
            if (!$failure_reason)
                return ResponseFactory::ajax('دلیل پایان مذاکره معتبر نیست', 403);
        }

        $task = Task::new(
            $saleWorkflow, Source::MANUAL, $creator->ID, $owner, $product_id, $userinfo,
            $saleWorkflow->states()->where('position_status', WorkflowStatePositionStatusType::START)->first());

        $task->description = 'ثبت دستی (ورودی ' . $actionType->toPersian() . ') توسط ' . $creator->display_name;
        if (!$need_tracking) {
            $task->fail(FailureReason::from($failure_reason));
        }
        $task->save();

        $action = Action::new($task, $actionType, $creator->ID, $result, Carbon::parse($next_action_date));
        $action->save();

        // TODO: Must Delete
        // ActionLog::save_visit_log(null,"Task{$task->id}Creation {$mobile}|{$email} by-" . AuthService::user_id());

        return ResponseFactory::ajax('ثبت شد');
    }

    public function newAction(Request $request, $task_id)
    {
        self::authorize();
        $actionType = ActionType::from($request->get('actionType'));
        $owner = AuthService::user();
        $result = $request->get('result');
        $plan_id = $request->get('private_plan');
        $need_tracking = $request->get('need_tracking');
        $next_action_date = $request->get('next_action_date');
        $failure_reason = empty($request->get('failure_reason')) ? null : $request->get('failure_reason');
        $refer_to = $request->get('refer_to');
        $priority = TaskPriority::from_value($request->get('priority'));
        $workflow = Workflow::find($request->get('workflow'));
        $product_id = $request->get('product_id');

        if (!$actionType instanceof ActionType)
            return ResponseFactory::ajax('کانال تماس نامعتبر است', 403);

        if (!$priority instanceof TaskPriority)
            return ResponseFactory::ajax('اولویت تسک نامعتبر است', 403);

        if (!$workflow instanceof Workflow)
            return ResponseFactory::ajax('نوع تسک برای تبدیل نامعتبر است', 403);

        if (mb_strlen($result) < 10)
            return ResponseFactory::ajax('توضیحات باید حداقل 10 حرف باشد.', 403);

        if (is_null($need_tracking))
            return ResponseFactory::ajax('وضعیت پیگیری بعدی را مشخص نکرده اید', 403);

        if ($need_tracking) {
            if (!Validation::is_valid_date($next_action_date))
                return ResponseFactory::ajax('تاریخ پیگیری بعدی وارد شده نامعتبر است', 403);
            if (Carbon::now()->gt(Carbon::parse($next_action_date)))
                return ResponseFactory::ajax('تاریخ پیگیری بعدی در گذشته تنظیم شده است', 403);
        } else {
            if (!$failure_reason || empty($failure_reason))
                return ResponseFactory::ajax('دلیل پایان مذاکره معتبر نیست', 403);
        }


        /** @var Task $task */
        $task = Task::find($task_id);

        # prevent duplicate task
        if ($task->product_id != $product_id) {
            $userinfo = UserInfo::fromTask($task);
            $oldTask = Task::alreadyExists($product_id, $userinfo, $workflow);
            if ($oldTask instanceof Task)
                return ResponseFactory::ajax("قبلا یک تسک مشابه ({$oldTask->full_name}:{$oldTask->product->title_short}) در سیستم ثبت شده و {$oldTask->owner->display_name} پیگیرشه. بهش بگو و بعدش این تسک رو ببند.", 403);
        }

        $action = Action::new($task, $actionType, $owner->ID, $result, Carbon::parse($next_action_date));
        $action->save();
        if (!$need_tracking) {
            $task->fail(FailureReason::from($failure_reason));
        }

        $task->owner_id = $refer_to;
        $task->priority = $priority;
        $task->workflow_id = $workflow->id;
        $task->product_id = $product_id;
        $task->save();

        if ($plan_id) {
            $plan = PaymentPlan::find($plan_id);
            $user = User::find($task->user_id);
            $type = ($plan->installment_count > 1) ? "اقساطی (" . to_persian($plan->installment_count) . " قسط)" : 'نقدی با تخفیف ویژه';
            $title = "ثبت نام $type در دوره {$plan->product->title_short}";
            $description = 'فعال سازی پلن خصوصی پس از پیگیری در workflow';
            $userRequest = UserRequest::new(UserRequestType::PAYMENT_PLAN_REQUEST(), $user, $title, $description);
            $userRequest->markAsAccepted(User::find(AuthService::user_id()), "با درخواست شما برای $title موافقت شده است.");
            $userRequest->setProduct($plan->product);
            $userRequest->setPaymentPlan($plan_id, Carbon::now()->addDays(14));
            $userRequest->save();
        }

        return ResponseFactory::ajax('ثبت شد');
    }

    public function delete(Request $request, $task_id)
    {
        authorize(['administrator', 'marketing_agent', 'marketing_manager']);

        $check = $request->get('check', 0);
        if (!$check)
            return ResponseFactory::json(['success' => false, 'message' => 'تیک تایید را بزنید'], 400);

        $task = Task::find($task_id);
        $task->delete();

        return ResponseFactory::ajax('حذف شد');
    }

    public function transferTasks(Request $request)
    {
        self::authorize();
        $from_owner = $request->get('from_owner');
        $to_owner = $request->get('to_owner');
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');
        $workflow = $request->get('workflow', 0);
        $check = $request->get('check', 0);

        if (empty($from_owner) || empty($to_owner))
            return ResponseFactory::json(['success' => false, 'message' => 'کاربر مبدا و مقصد هر دو باید مشخص شوند.'], 400);

        if (!Validation::is_valid_date($start_date) || !Validation::is_valid_date($end_date))
            return ResponseFactory::json(['success' => false, 'message' => 'هر دو تاریخ شروع و پایان بررسی باید معتبر باشند'], 400);

        if (!$check)
            return ResponseFactory::json(['success' => false, 'message' => 'تیک تایید انتقال را نزده اید'], 400);

        if ($workflow == 'all') {
            $sale = Workflow::find(1);
            $saleStartStatusPosition = WorkflowState::where('workflow_id', $sale->id)->where('position_status', WorkflowStatePositionStatusType::START)->pluck('id')->toArray();
            $saleMiddleStatusPosition = WorkflowState::where('workflow_id', $sale->id)->where('position_status', WorkflowStatePositionStatusType::MIDDLE)->pluck('id')->toArray();
            $saleTasks = Task::where('workflow_id', $sale->id)->whereIn('workflow_state_id', array_merge($saleStartStatusPosition, $saleMiddleStatusPosition))
                ->where('owner_id', $from_owner)->where('next_action_date','>',$start_date)->where('next_action_date','<=',$end_date)->get();

            $nonSaleStatusPositions = WorkflowState::where('workflow_id', '!=', $sale->id)->where('position_status', WorkflowStatePositionStatusType::START)->pluck('id')->toArray();
            $otherTasks = Task::where('workflow_id' ,'!=', $sale->id)->whereIn('workflow_state_id', $nonSaleStatusPositions)
                ->where('owner_id', $from_owner)->where('next_action_date','>',$start_date)->where('next_action_date','<=',$end_date)->get();
            $tasks = $saleTasks->concat($otherTasks);
        } else {
            $positionStatuses = WorkflowState::whereIn('position_status', [WorkflowStatePositionStatusType::START, WorkflowStatePositionStatusType::MIDDLE])->pluck('id')->toArray();

            $tasks = Task::where('workflow_id', Workflow::find($workflow)->id)
                ->whereIn('workflow_state_id', $positionStatuses)
                ->where('owner_id', $from_owner)
                ->where('next_action_date', '>', $start_date)->where('next_action_date', '<=', $end_date)->get();
        }

        foreach ($tasks as $task) {
            if ($to_owner == 'callcenters') {
                $new_owner_id = Task::recommendProperOwnerId();
            } else {
                $new_owner_id = $to_owner;
            }
            $task->owner_id = $new_owner_id;
            $task->save();
        }


        return ResponseFactory::ajax($tasks->count() . " تسک منتقل شد ");
    }

    public function createConsultTasks(Request $request)
    {
        self::authorize();
        $product = Product::find($request->get('product_id'));
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');
        $owner_ids = $request->get('owner_ids');
        $min_progress = $request->get('min_progress');
        $check = $request->get('check', 0);

        if (!($product instanceof Product))
            return ResponseFactory::json(['success' => false, 'message' => 'دوره مشخص نشده است'], 400);

        if (!Validation::is_valid_date($start_date) || !Validation::is_valid_date($end_date))
            return ResponseFactory::json(['success' => false, 'message' => 'هر دو تاریخ شروع و پایان بررسی باید معتبر باشند'], 400);

        if (empty($owner_ids))
            return ResponseFactory::json(['success' => false, 'message' => 'افراد صاحب تسک را مشخص نکرده اید'], 400);

        if (!$check)
            return ResponseFactory::json(['success' => false, 'message' => 'تیک تایید را نزده اید'], 400);

        $enrollments = Enrollment::where('product_id', $product->id)->whereNull('refunded_at')
            ->where('created_at', '>', $start_date)->where('created_at', '<=', $end_date)->get();
        $count = 0;

        $days = ceil((count($enrollments) / count($owner_ids)) / 30);
        $oi = 0;

        $consult = Workflow::find(5);
        $startWorkflowState = $consult->states()->where('position_status', WorkflowStatePositionStatusType::START)->first();
        foreach ($enrollments as $e) {
            if ($e->progress_percent < $min_progress)
                continue;
            $userinfo = UserInfo::fromUser($e->user_id);
            if (Task::alreadyExists($product->id, $userinfo, $consult) || !Validation::is_valid_mobile($e->user->mobile))
                continue;
            $owner_id = $owner_ids[($oi++) % count($owner_ids)];  // cycle into owners
            $task = Task::new(
                $consult,
                Source::MASS_CREATION,
                AuthService::user_id(),
                $owner_id,
                $product->id,
                $userinfo,
                $startWorkflowState
            );
            $rand_hour = rand(10, 17);
            $rand_min = rand(10, 59);
            $task->next_action_date = Carbon::parse(date("Y-m-d $rand_hour:$rand_min:00"))->addDays(rand(1, $days));
            $fa_date = to_persian_date($e->created_at, '%d %B، H:i');
            $task->description = "مشاوره دوره الفبا (ثبت نام در $fa_date)";
            $task->save();
            $count++;
        }

        return ResponseFactory::ajax("$count تسک مشاوره برای دوره $product->title_short ایجاد شد ");
    }

    public function createSalesTasks(Request $request)
    {
        self::authorize();
        $source_product = Product::find($request->get('src_product_id'));
        $target_product = Product::find($request->get('dst_product_id'));
        $owner_ids = $request->get('owner_ids');
        $check = $request->get('check', 0);

        if (!($source_product instanceof Product) || !($target_product instanceof Product))
            return ResponseFactory::json(['success' => false, 'message' => 'دوره های مبدا و مقصد مشخص نشده است'], 400);

        if (empty($owner_ids))
            return ResponseFactory::json(['success' => false, 'message' => 'افراد صاحب تسک را مشخص نکرده اید'], 400);

        if (!$check)
            return ResponseFactory::json(['success' => false, 'message' => 'تیک تایید را نزده اید'], 400);

        $enrollments = Enrollment::where('product_id', $source_product->id)->whereNull('refunded_at')->get();
        $count = 0;

        $days = ceil((count($enrollments) / count($owner_ids)) / 30);
        $oi = 0;
        $sale = Workflow::find(1);
        $startWorkflowState = $sale->states()->where('position_status', WorkflowStatePositionStatusType::START)->first();
        foreach ($enrollments as $e) {
            $userinfo = UserInfo::fromUser($e->user_id);
            if (!Validation::is_valid_mobile($e->user->mobile) || Task::alreadyExists($target_product->id, $userinfo, $sale))
                continue;

            $owner_id = $owner_ids[($oi++) % count($owner_ids)];  // cycle into owners
            $task = Task::new(
                $sale,
                Source::MASS_CREATION(),
                AuthService::user_id(),
                $owner_id,
                $target_product->id,
                $userinfo,
                $startWorkflowState
            );
            $rand_hour = rand(10, 17);
            $rand_min = rand(10, 59);
            $task->next_action_date = Carbon::parse(date("Y-m-d $rand_hour:$rand_min:00"))->addDays(rand(1, $days));
            $fa_date = to_persian_date($e->created_at);
            $task->description = "پیشنهاد خرید دوره $target_product->title_short به دانشجویان $source_product->title_short ($e->progress_percent% دیده)<br>$fa_date ، $source_product->title_short رو خریده.";
            $task->save();
            $count++;
        }

        return ResponseFactory::ajax("$count تسک فروش برای دوره $target_product->title_short ایجاد شد ");
    }

    public function edit(Request $request, $task_id)
    {
        self::authorize();
        $task = Task::find($task_id);

        $owner = $request->get('owner');
        $fullname = $request->get('fullname');
        $mobile = to_english($request->get('mobile'));
        $email = to_english($request->get('email'));
        $priority = TaskPriority::from($request->get('priority'));
        $description = $request->get('description');
        $next_action_date = $request->get('next_action_date');

        if (!is_numeric($owner))
            return ResponseFactory::ajax('مسئول تسک معتبر نیست', 403);

        if (!Validation::is_valid_mobile($mobile))
            return ResponseFactory::ajax('موبایل نامعتبر است', 403);

        if (mb_strlen($description) < 10)
            return ResponseFactory::ajax('توضیحات باید حداقل 10 حرف باشد.', 403);

        if ($next_action_date && !Validation::is_valid_date($next_action_date))
            return ResponseFactory::ajax('تاریخ پیگیری بعدی وارد شده نامعتبر است', 403);
        if ($next_action_date && Carbon::now()->gt(Carbon::parse($next_action_date)))
            return ResponseFactory::ajax('تاریخ پیگیری بعدی در گذشته تنظیم شده است', 403);

        // prevent duplication on edit
        if ($task->mobile != $mobile || $task->email != $email) {
            $oldTask = Task::where('id', '!=', $task->id)
                ->where('product_id', $task->product_id)
                ->where(function ($query) use ($mobile, $email) {
                    $query->orWhere('mobile', $mobile);
                    $query->orWhere('email', $email);
                })->first();
            if ($oldTask instanceof Task)
                return ResponseFactory::ajax("قبلا تسکی با موبایل یا ایمیل مشابه در سیستم ثبت شده و {$oldTask->owner->display_name} پیگیرشه. باهاش هماهنگ باش.", 403);
        }

        $task->owner_id = $owner;
        $task->full_name = $fullname;
        $task->priority = $priority;
        $task->mobile = $mobile;
        $task->email = $email;
        $task->description = $description;
        $task->next_action_date = Carbon::parse($next_action_date);
        $task->save();

        // TODO: Must Delete
        // ActionLog::save_visit_log(null,"TaskEdit {$mobile}|{$email} by-" . AuthService::user_id());

        return ResponseFactory::ajax('ویرایش شد');
    }
}
