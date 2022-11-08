<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\Entities\Action;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\UserInfo;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\FailureReason;
use Modules\BPM\Enums\TaskPriority;

class ActionsController extends Controller
{
    public function newAction(Request $request, $task_id)
    {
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
}
