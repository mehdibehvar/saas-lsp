<?php

namespace App\Core\BPMS\Shared\Http\Controllers;

use App\Core\BPMS\Shared\DTOs\NewWorkflowLinkDTO;
use App\Core\BPMS\Shared\Entities\Task;
use App\Core\BPMS\Shared\Entities\Workflow\Workflow;
use App\Core\BPMS\Shared\Enums\Source;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Core\BPMS\Shared\Enums\WorkflowStateActionType;
use App\Core\BPMS\Shared\Http\Requests\Web\Workflow\Front\StoreRequest;
use App\Core\BPMS\Shared\Validators\Workflow\CreateWorkflowLinkValidator;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Facades\ProductService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;

class WorkflowLinkController extends Controller
{
    public function formLinks(Request $request)
    {
        $user = UserService::user();
        if (!$user->isATeamMemeber()) {
            return WebResponse::redirectForbidden('', 'You must be a team member & logged in ...');
        }

        $products = ProductService::getOnSaleProducts(ProductType::ExpertCourse);
        $referrers = WorkflowStateActionType::list();
        $owners = User::findByRole('crm_manager', 'crm_member', 'call_center');
        $saleWorkflow = Workflow::find(1);

        return WebResponse::view('front.pages.forms.links', compact('products', 'referrers', 'owners', 'user', 'saleWorkflow'));
    }

    public function form(Request $request)
    {
        $expertProducts = ProductService::getOnSaleProducts(ProductType::ExpertCourse);
        $user = UserService::user();
        $ownerIds = User::getCrmUsers();
        $product = ProductService::find($request->get('p'));
        $saleWorkflow = Workflow::find(1);
        $workflow = $request->get('w', $saleWorkflow->id);
        $owner = $request->get('o');

        try {
            $referer = WorkflowStateActionType::from($request->get('r'))->toPersian();
        } catch (\Exception $e) {
            $referer = null;
        }
        return WebResponse::view('front.pages.forms.workflow', compact('product', 'expertProducts', 'user', 'ownerIds', 'workflow', 'owner', 'referer'));
    }

    public function store(StoreRequest $request)
    {
        $createWorkflowLinkValidator = CreateWorkflowLinkValidator::validateOrFail($request->all());
        $newWorkflowLinkDTO = NewWorkflowLinkDTO::fromRequest($request->all());

        $oldTask = Task::alreadyExists($newWorkflowLinkDTO->getProduct()->id, $newWorkflowLinkDTO->getUser(), $newWorkflowLinkDTO->getWorkflow());
        if (!$oldTask) {
            return JsonResponse::forbidden("شما قبلا یک درخواست برای این دوره %s داده اید", $newWorkflowLinkDTO->getProduct()->title_short);
        }

        if (!$newWorkflowLinkDTO->getOwnerId()) {
            $owner = Task::recommendProperOwnerId();
        }

        $task = Task::new(
            $newWorkflowLinkDTO->getUser(),
            Source::from($createWorkflowLinkValidator->get('source')),
            $newWorkflowLinkDTO->getProduct()->id,
            $newWorkflowLinkDTO->getCreatorId(),
            $owner,
            $newWorkflowLinkDTO->getWorkflow(),
        );

        if (is_array($newWorkflowLinkDTO->getDescription())) {
            $task->description = implode("<br>", $newWorkflowLinkDTO->getDescription());
        } else {
            $task->description = $newWorkflowLinkDTO->getDescription();
        }

        $task->last_action_date = Carbon::now();
        $task->next_action_date = $this->setNextActionDate($createWorkflowLinkValidator->get('time2call'));
        $task->priority = $newWorkflowLinkDTO->getPriority();
        $task->save();

        return JsonResponse::success('درخواست شما ثبت شد');
    }

    private function setNextActionDate($time2call): Carbon
    {
        if ($time2call && str_contains($time2call, '-')) {
            [$startHour, $endHour] = explode("-", $time2call);
            $randHour = str_pad(rand($startHour, $endHour - 1), 2, "0", STR_PAD_LEFT);
            $randMin = rand(10, 59);

            $scheduledForToday = Carbon::parse(date("Y-m-d $randHour:$randMin:00"));
            if (Carbon::now()->hour < $endHour) {
                return $scheduledForToday;
            } else {
                return $scheduledForToday->addDay();
            }
        }

        return Task::recommendProperNextActionDate();
    }
}
