<?php

namespace BPM\Shared\Http\Controllers;

use App\Core\User\Entities\UserRequest;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\Lang;
use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\User\Entities\User;
use App\Modules\BPM\Http\Controllers\PaymentPlan;
use App\Modules\BPM\Http\Controllers\UserRequestType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use BPM\Shared\DTOs\NewSubTaskDTO;
use BPM\Shared\Entities\SubTask;
use BPM\Shared\Entities\Task;
use BPM\Shared\Enums\FailureReason;
use App\Core\BPMS\Shared\Exception\Business\TaskApplicationException;
use App\Core\BPMS\Shared\Validators\Tasks\CreateSubTaskValidator;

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
                'entity_type' => 'product',
                'entity_id' => $newSubTaskDTO->getProductId(),
            ]);

            if ($newSubTaskDTO->getPlanId()) {
                $this->applyPaymentPlan($user, $newSubTaskDTO->getPlanId());
            }

            $task->runTaskWorkflowStateActions();
        } catch (BusinessException $exception) {
            return JsonResponse::forbidden($exception->getMessage());
        }

        return JsonResponse::success('ثبت شد');
    }

    private function applyPaymentPlan(User $user, int $planId)
    {
        //TODO: There is where the chosen plan should be applied to the task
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
            //TODO: Must be gotten from form
            $task->fail(FailureReason::NO_TIME);
        }

        return $task;
    }
}
