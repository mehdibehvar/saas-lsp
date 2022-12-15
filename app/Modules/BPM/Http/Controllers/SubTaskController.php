<?php

namespace Modules\BPM\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use App\Utilities\Lang;
use App\Utilities\ResponseFactory;
use Core\Contracts\Exceptions\BusinessException;
use Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\DTOs\NewSubTaskDTO;
use Modules\BPM\Entities\SubTask;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Enums\EntranceChannelType;
use Modules\BPM\Enums\FailureReason;
use Modules\BPM\Exception\Business\TaskApplicationException;
use Modules\BPM\Validators\Tasks\CreateSubTaskValidator;
use Modules\BPM\Validators\Workflow\CreateActionValidator;

class SubTaskController extends Controller
{
    public function create(Request $request, Task $task)
    {
        $createSubTaskValidator = CreateSubTaskValidator::validateOrFail($request->all());
        $newSubTaskDTO = NewSubTaskDTO::fromRequest($createSubTaskValidator->all());

        $user = UserService::find($task->user_id);
        $owner = UserService::user();

        try {

            $task = $this->checkNewSubTaskConditions($task, $user, $newSubTaskDTO);

            SubTask::new($task, $newSubTaskDTO->getEntranceChannelType(), $owner->id, $newSubTaskDTO->getResult(), $newSubTaskDTO->getNextActionDate())->save();

            $task->update([
                'owner_id' => $newSubTaskDTO->getReferTo(),
                'priority' => $newSubTaskDTO->getPriority(),
                'workflow_id' => $newSubTaskDTO->getWorkflow()->id,
                'product_id' => $newSubTaskDTO->getProductId(),
            ]);

            if ($newSubTaskDTO->getPlanId()) {
                $this->applyPaymentPlan($user, $newSubTaskDTO->getPlanId());
            }

        } catch (BusinessException $exception) {
            return JsonResponse::forbidden($exception->getMessage());
        }

        return JsonResponse::success('ثبت شد');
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

    /**
     * @throws TaskApplicationException
     */
    private function checkNewSubTaskConditions(Task $task, User $user, NewSubTaskDTO $newSubTaskDTO): Task
    {
        if (!$task->hasTheSameProduct($newSubTaskDTO->getProductId())) {
            $oldTask = Task::alreadyExists($newSubTaskDTO->getProductId(), $user, $newSubTaskDTO->getWorkflow());
            if ($oldTask) {
                throw TaskApplicationException::theSameTaskAlreadyExists($oldTask);
            }
        }

        if (!$newSubTaskDTO->isNeedTracking()) {
            $task->fail(FailureReason::from($newSubTaskDTO->getFailureReason()));
        }

        return $task;
    }
}
