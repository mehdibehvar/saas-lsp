<?php

namespace Modules\BPM\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\Source;
use Modules\BPM\Enums\TaskPriority;
use Modules\BPM\Http\Requests\Web\Workflow\Front\StoreRequest;
use Modules\BPM\Validators\Workflow\CreateWorkflowLinkValidator;
use Modules\LMS\Facades\ProductService;

class WorkflowLinkController extends Controller
{
    public function formLinks(Request $request)
    {
        $user = UserService::user();
        if (!$user->isATeamMemeber()) {
            return WebResponse::redirectForbidden('', 'You must be a team member & logged in ...');
        }

        $products = ProductService::getOnSaleProducts(ProductType::EXPERT_COURSE);
        $referrers = ActionType::list();
        $owners = User::findByRole('crm_manager', 'crm_member', 'call_center');
        $saleWorkflow = Workflow::find(1);

        return WebResponse::appView('front.pages.forms.links', compact('products', 'referrers', 'owners', 'user', 'saleWorkflow'));
    }

    public function form(Request $request)
    {
        $expertProducts = ProductService::getOnSaleProducts(ProductType::EXPERT_COURSE);
        $user = UserService::user();
        $ownerIds = User::getCrmUsers();
        $product = ProductService::find($request->get('p'));
        $saleWorkflow = Workflow::find(1);
        $workflow = $request->get('w', $saleWorkflow->id);
        $owner = $request->get('o');
        try {
            $referer = ActionType::from($request->get('r'))->toPersian();
        } catch (\Exception $e) {
            $referer = null;
        }
        return WebResponse::appView('front.pages.forms.workflow', compact('product', 'expertProducts', 'user', 'ownerIds', 'workflow', 'owner', 'referer'));
    }

    public function store(StoreRequest $request)
    {
        $createWorkflowLinkValidator = CreateWorkflowLinkValidator::validateOrFail($request->all());
        $creatorId = $createWorkflowLinkValidator->get('creator') ?? User::SYSTEM_ID;
        $priority = $createWorkflowLinkValidator->get('priority') ?
            TaskPriority::from($createWorkflowLinkValidator->get('priority'))->value :
            TaskPriority::MEDIUM->value;

        $product = ProductService::find($createWorkflowLinkValidator->get('product_id'));
        $workflow = Workflow::find($createWorkflowLinkValidator->get('workflow'));
        $user = UserService::findByMobileAndEmail($createWorkflowLinkValidator->get('mobile'), $createWorkflowLinkValidator->get('mobile'));
        $oldTask = Task::alreadyExists($product->id, $user, $workflow);
        if (!$oldTask) {
            return JsonResponse::forbidden("شما قبلا یک درخواست برای دوره $product->title_short داده اید.");
        }

        if (is_null($createWorkflowLinkValidator->get('owner'))) {
            $owner = Task::recommendProperOwnerId();
        }

        $task = Task::new($user, Source::from($createWorkflowLinkValidator->get('source')), $product->id, $creatorId, $owner, $workflow);

        if (is_array($createWorkflowLinkValidator->get('description'))) {
            $task->description = implode("<br>", $createWorkflowLinkValidator->get('description'));
        } else {
            $task->description = $createWorkflowLinkValidator->get('description');
        }

        $task->last_action_date = Carbon::now();
        $task->next_action_date = $this->setNextActionDate($createWorkflowLinkValidator->get('time2call'));
        $task->priority = $priority;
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
