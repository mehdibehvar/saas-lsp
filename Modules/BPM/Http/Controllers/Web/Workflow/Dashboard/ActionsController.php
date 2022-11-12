<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Dashboard;

use App\Utilities\Lang;
use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\Entities\Action;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\UserInfo;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\FailureReason;
use Modules\BPM\Validations\ActionsValidation;
use Modules\User\Entities\User;
use Services\User\UserService;

class ActionsController extends Controller
{
    public function __construct(private UserService $userService, private User $user)
    {
    }

    public function create(Request $request, Task $task)
    {
        $actionsValidation = ActionsValidation::fromRequest($request->all());
        if ($actionsValidation->hasErrors()) {
            return $actionsValidation->errors();
        }

        $owner = $this->userService->user();
        $workflow = Workflow::find($actionsValidation->get('workflow'));
        $planId = $actionsValidation->get('private_plan');

        # prevent duplicate task
        if ($task->product_id != $actionsValidation->get('product_id')) {
            $userinfo = UserInfo::fromTask($task);
            $oldTask = Task::alreadyExists($actionsValidation->get('product_id'), $userinfo, $workflow);

            if ($oldTask instanceof Task)
                return ResponseFactory::json("قبلا یک تسک مشابه ({$oldTask->full_name}:{$oldTask->product->title_short}) در سیستم ثبت شده و {$oldTask->owner->display_name} پیگیرشه. بهش بگو و بعدش این تسک رو ببند.", 403);
        }

        $action = Action::new(
            $task,
            ActionType::from($actionsValidation->get('actionType')),
            $owner->id,
            $actionsValidation->get('result'),
            Carbon::parse($actionsValidation->get('next_action_date'))
        );
        $action->save();
        if (!$actionsValidation->get('need_tracking')) {
            $task->fail(FailureReason::from($actionsValidation->get('failure_reason')));
        }

        $task->owner_id = $actionsValidation->get('refer_to');
        $task->priority = $actionsValidation->get('priority');
        $task->workflow_id = $workflow->id;
        $task->product_id = $actionsValidation->get('product_id');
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
