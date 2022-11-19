<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Front;

use App\Services\ResponseFactory\ResponseFactory;
use App\Utilities\Lang;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\DTOs\NewTaskDTO;
use Modules\BPM\DTOs\UserInfo;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\Source;
use Modules\BPM\Enums\TaskPriority;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;
use Modules\BPM\Http\Requests\Web\Workflow\Front\StoreRequest;
use Modules\Product\Entities\Product;
use Modules\Product\Enums\ProductType;
use Modules\User\Entities\User;
use Services\User\UserAdapter;
use Services\User\UserService;
use Symfony\Component\HttpFoundation\Response;
use function Modules\BPM\Http\Controllers\Workflow\Front\str_contains;

class WorkflowController extends Controller
{
    public function __construct(private UserService $userService,private User $user, private Product $product)
    {}

    public function formLinks(Request $request)
    {
        $user =$this->userService->user();
        if (!$user->is_team_member())
            return redirect()->back(Response::HTTP_FORBIDDEN)->withErrors(['msg' => 'You must be a team member & logged in ...']);

        $products = $this->product::getOnSaleProducts(ProductType::EXPERT_COURSE);
        $referrers = ActionType::list();
        $owners = $this->user::findByRole('crm_manager', 'crm_member', 'call_center');
        $saleWorkflow = Workflow::find(1);
        return ResponseFactory::theme('front.pages.forms.links', compact('products', 'referrers', 'owners', 'user', 'saleWorkflow'));
    }

    public function form(Request $request)
    {
        $expert_products = $this->product::getOnSaleProducts(ProductType::EXPERT_COURSE);
        $user = $this->userService->user();
        $ownerIds = $this->user::getCrmUsers('ids');
        $product = $this->product::find($request->get('p'));
        $saleWorkflow = Workflow::find(1);
        $workflow = $request->get('w', $saleWorkflow->id);
        $owner = $request->get('o');
        try {
            $referer = ActionType::from($request->get('r'))->toPersian();
        } catch (\Exception $e) {
            $referer = null;
        }
        return ResponseFactory::theme('front.pages.forms.workflow', compact('product', 'expert_products', 'user', 'ownerIds', 'workflow', 'owner', 'referer'));
    }

    public function store(StoreRequest $request)
    {
        $creator_id = $request->get('creator', $this->user::SYSTEM_ID);
        $priority = $request->get('priority') ? TaskPriority::from($request->get('priority')) : TaskPriority::MEDIUM;
        $fullname = $request->get('fullname');
        $mobile = Lang::toPersian($request->get('mobile'));
        $email = Lang::toPersian($request->get('email'));
        $description = strip_tags($request->get('description'));
        $time2call = $request->get('time2call');
        $owner = $request->get('owner');

        $source = Source::from($request->get('source'));
        if (!($source instanceof Source))
            return ResponseFactory::json('منبع ارسال فرم نامعتبر است', Response::HTTP_FORBIDDEN);

        if ($owner && !in_array($owner, $this->user::getCrmUsers('ids')))
            return ResponseFactory::json('مشاور انتخابی معتبر نیست', Response::HTTP_FORBIDDEN);

        $product = $this->product::find($request->get('product_id'));
        $workflow = Workflow::find($request->get('workflow'));
        $userinfo = new UserInfo($fullname, $mobile, $email);
        $oldTask = Task::alreadyExists($product->id, $userinfo, $workflow);
        if ($oldTask instanceof Task)
            return ResponseFactory::ajax("شما قبلا یک درخواست برای دوره $product->title_short داده اید.");

        if (is_null($owner))
            $owner = Task::recommendProperOwnerId();

        $newTaskDTO = new NewTaskDTO();
        $newTaskDTO->workflow = $workflow;
        $newTaskDTO->source = $source;
        $newTaskDTO->creatorId = $creator_id;
        $newTaskDTO->owner = $owner;
        $newTaskDTO->productId = $product->id;
        $newTaskDTO->userInfo = $userinfo;
        $newTaskDTO->workflowState = $workflow->states()->where('position_status', WorkflowStatePositionStatusType::START)->first();
        $task = Task::new($newTaskDTO);

        if (is_array($description)) {
            $task->description = implode("<br>", $description);
        } else {
            $task->description = $description;
        }

        $task->last_action_date = Carbon::now();

        if ($time2call && str_contains($time2call, '-')) {
            [$h_start, $h_end] = explode("-", $time2call);
            $randHour = str_pad(rand($h_start, $h_end - 1), 2, "0", STR_PAD_LEFT);
            $randMin = rand(10, 59);
            if (Carbon::now()->hour < $h_end) {    // schedule today
                $task->next_action_date = Carbon::parse(date("Y-m-d $randHour:$randMin:00"));
            } else { // schedule tomorrow
                $task->next_action_date = Carbon::parse(date("Y-m-d $randHour:$randMin:00"))->addDay();
            }
        } else {
            $task->next_action_date = Task::recommendProperNextActionDate();
        }

        $task->priority = $priority;
        $task->save();
        return ResponseFactory::json('درخواست شما ثبت شد', Response::HTTP_OK);
    }
}
