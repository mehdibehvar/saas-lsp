<?php

namespace Modules\BPM\Http\Controllers\Workflow;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use App\Utilities\Lang;
use App\Utilities\ResponseFactory;
use Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\Entities\SubTask;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Enums\EntranceChannelType;
use Modules\BPM\Enums\FailureReason;
use Modules\BPM\Validators\Tasks\CreateSubTaskValidator;

class SubTaskController extends Controller
{
    public function create(Request $request, Task $task)
    {
        $actionsValidator = CreateSubTaskValidator::validateOrFail($request->all());

        $owner = UserService::user();
        $workflow = Workflow::find($actionsValidator->get('workflow'));
        $user = UserService::find($task->user_id);
        $planId = $actionsValidator->get('private_plan');

        # prevent duplicate task
        if ($task->product_id != $actionsValidator->get('product_id')) {
            $oldTask = Task::alreadyExists($actionsValidator->get('product_id'), $user, $workflow);
            if ($oldTask) {
                return JsonResponse::forbidden(sprintf("قبلا یک تسک مشابه (%s:%s) در سیستم ثبت شده و (%s) پیگیرشه، باهاش هماهنگ باش.", $oldTask->full_name, $oldTask->product->title_short, $oldTask->owner->display_name));
            }
        }

        $action = SubTask::new(
            $task,
            EntranceChannelType::from($actionsValidator->get('actionType')),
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
            $this->applyPaymentPlan($user, $planId);
        }

        return ResponseFactory::json('ثبت شد');
    }

    private function applyPaymentPlan(User $user, int $planId)
    {
        $plan = PaymentPlan::find($planId);
        $type = sprintf("اقساطی ( %s نقدی یا تخفیف ویژه : %s قسط", $plan->installment_count > 1, Lang::toPersian($plan->installment_count));
        $title = sprintf("ثبت نام در دوره %s - %s", $plan->product->title_short, $type);
        $description = 'فعال سازی پلن خصوصی پس از پیگیری در workflow';
        $userRequest = UserRequest::new(UserRequestType::PAYMENT_PLAN_REQUEST(), $user, $title, $description);
        $userRequest->markAsAccepted($user, "با درخواست شما برای $title موافقت شده است.");
        $userRequest->setProduct($plan->product);
        $userRequest->setPaymentPlan($planId, Carbon::now()->addDays(14));
        $userRequest->save();
    }
}
