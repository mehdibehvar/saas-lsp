<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Dashboard;

use App\Utilities\Lang;
use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\DTOs\UserInfo;
use Modules\BPM\Entities\SubTask;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Enums\SubTaskType;
use Modules\BPM\Enums\FailureReason;
use Modules\BPM\Validators\ActionsValidator;
use Modules\User\Entities\User;
use Services\User\UserService;

class SubTaskController extends Controller
{
    public function __construct(private UserService $userService, private User $user)
    {
    }

    public function create(Request $request, Task $task)
    {
        $actionsValidator = ActionsValidator::fromRequest($request->all());
        if ($actionsValidator->hasErrors()) {
            return $actionsValidator->errors();
        }

        $owner = $this->userService->user();
        $workflow = Workflow::find($actionsValidator->get('workflow'));
        $planId = $actionsValidator->get('private_plan');

        # prevent duplicate task
        if ($task->product_id != $actionsValidator->get('product_id')) {
            $userinfo = UserInfo::fromTask($task);
            $oldTask = Task::alreadyExists($actionsValidator->get('product_id'), $userinfo, $workflow);

            if ($oldTask instanceof Task)
                return ResponseFactory::json("قبلا یک تسک مشابه ({$oldTask->full_name}:{$oldTask->product->title_short}) در سیستم ثبت شده و {$oldTask->owner->display_name} پیگیرشه. بهش بگو و بعدش این تسک رو ببند.", 403);
        }

        $action = SubTask::new(
            $task,
            SubTaskType::from($actionsValidator->get('actionType')),
            $owner->id,
            $actionsValidator->get('result'),
            Carbon::parse($actionsValidator->get('next_action_date'))
        );
        $action->save();
        if (!$actionsValidator->get('need_tracking')) {
            $task->fail(FailureReason::from($actionsValidator->get('failure_reason')));
        }

        $task->owner_id = $actionsValidator->get('refer_to');
        $task->priority = $actionsValidator->get('priority');
        $task->workflow_id = $workflow->id;
        $task->product_id = $actionsValidator->get('product_id');
        $task->save();

        if ($planId) {
            $plan = PaymentPlan::find($planId);
            $user = $this->user::find($task->user_id);
            $type = ($plan->installment_count > 1) ? "اقساطی (" . Lang::toPersian($plan->installment_count) . " قسط)" : 'نقدی با تخفیف ویژه';
            $title = "ثبت نام $type در دوره {$plan->product->title_short}";
            $description = 'فعال سازی پلن خصوصی پس از پیگیری در workflow';
            $userRequest = UserRequest::new(UserRequestType::PAYMENT_PLAN_REQUEST(), $user, $title, $description);
            $userRequest->markAsAccepted($user, "با درخواست شما برای $title موافقت شده است.");
            $userRequest->setProduct($plan->product);
            $userRequest->setPaymentPlan($planId, Carbon::now()->addDays(14));
            $userRequest->save();
        }

        return ResponseFactory::json('ثبت شد');
    }
}
