<?php

namespace Modules\BPM\Http\Controllers\Workflow\Front;

use App\Adapters\UserAdapter;
use App\Models\User;
use App\Services\ResponseFactory\ResponseFactory;
use App\Services\ResponseFactory\ResponseWebFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\Source;
use Modules\BPM\Enums\TaskPriority;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;
use Symfony\Component\HttpFoundation\Response;

class WorkflowController extends Controller
{
    public function __construct(private User $user)
    {
    }

    public function formLinks(Request $request)
    {
        $user = auth()->user();
        if (!$user->is_team_member())
            return redirect()->back(Response::HTTP_FORBIDDEN)->withErrors(['msg' => 'You must be a team member & logged in ...']);

        $products = Product::getOnSaleProducts(ProductType::EXPERT_COURSE);
        $referers = ActionType::list();
        $owners = User::findByRole('crm_manager', 'crm_member', 'call_center');
        $saleWorkflow = Workflow::find(1);
        return ResponseFactory::theme('front.pages.forms.links', compact('products', 'referers', 'owners', 'user', 'saleWorkflow'));
    }

    public function form(Request $request)
    {
        $expert_products = Product::getOnSaleProducts(ProductType::EXPERT_COURSE);
        $user = UserAdapter::authenticatedUser();
        $owner_ids = $this->user::getCrmUsers('ids');
        $product = Product::find($request->get('p'));
        $saleWorkflow = Workflow::sale();
        $workflow = $request->get('w', $saleWorkflow->id);// used to be g
        $owner = $request->get('o');
        try {
            $referer = ActionType::from($request->get('r'))->toPersian();
        } catch (\Exception $e) {
            $referer = null;
        }
        return ResponseFactory::view('front.pages.forms.workflow', compact('product', 'expert_products', 'user', 'owner_ids', 'workflow', 'owner', 'referer'));
    }

    public function store(Request $request)
    {
        $workflow = $request->get('workflow') ? Workflow::find($request->get('workflow')) : '';
        $source = $request->get('source') ? Source::from($request->get('source')) : '';
        $product = Product::find($request->get('product_id'));
        $creator_id = $request->get('creator', AuthService::system_id());
        $priority = $request->get('priority') ? TaskPriority::from($request->get('priority')) : TaskPriority::MEDIUM;
        $fullname = $request->get('fullname');
        $mobile = to_english($request->get('mobile'));
        $email = to_english($request->get('email'));
        $description = xss_clean($request->get('description'));
        $time2call = $request->get('time2call');
        $owner = $request->get('owner');

        if (!Validation::is_valid_mobile($mobile))
            return ResponseFactory::ajax('شماره همراه نامعتبر', 422);

        if (!($workflow instanceof Workflow))
            return ResponseFactory::ajax('نوع فرم ارسالی نامعتبر است', 403);

        if (!($source instanceof Source))
            return ResponseFactory::ajax('منبع ارسال فرم نامعتبر است', 403);

        if (!$product)
            return ResponseFactory::ajax('دوره انتخابی معتبر نیست', 403);

        if (!is_numeric($creator_id))
            return ResponseFactory::ajax('ایجاد کننده نامعتبر است', 403);

        if (!Validation::is_valid_fullname($fullname))
            return ResponseFactory::ajax('نام کامل خود را به درستی وارد کنید', 403);

        if (!Validation::is_valid_mobile($mobile))
            return ResponseFactory::ajax('شماره موبایل وارد شده نامعتبر است', 403);

        if ($email && !Validation::is_valid_email($email))
            return ResponseFactory::ajax('ایمیل وارد شده نامعتبر است', 403);

        if ($owner && !in_array($owner, User::getCrmUsers('ids')))
            return ResponseFactory::ajax('مشاور انتخابی معتبر نیست', 403);


        $userinfo = new UserInfo($fullname, $mobile, $email);
        $oldTask = Task::alreadyExists($product->id, $userinfo, $workflow);
        if ($oldTask instanceof Task)
            return ResponseFactory::ajax("شما قبلا یک درخواست برای دوره $product->title_short داده اید.");

        if (is_null($owner))
            $owner = Task::recommendProperOwnerId();

        $task = Task::new($workflow, $source, $creator_id, $owner, $product->id, $userinfo, $workflow->states()->where('position_status', WorkflowStatePositionStatusType::START)->first());

        if (is_array($description)) {
            $task->description = implode("<br>", $description);
        } else {
            $task->description = $description;
        }

        $task->last_action_date = Carbon::now();

        if ($time2call && strContains($time2call, '-')) {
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
        return ResponseFactory::ajax('درخواست شما ثبت شد');
    }

    public function fixMobileAndEmail(Request $request)
    {
        if(!AuthService::isAdminUser()) {
            return ResponseFactory::redirectBack();
        }
        if (is_null($request->get('from')) or is_null($request->get('to'))) {
            return ResponseFactory::view('front.pages.mobile-fixer');
        }
        $from = $request->get('from');
        $to = $request->get('to');

        $tasks = Task::skip($from)->take($to)->get();
        $tasksResult = $this->correctMobileAndEmail($tasks,
            !is_null($request->get('action')) and !is_null($request->get('check'))
        );

        return ResponseFactory::view('app.customers.workflow.fix-mobile-email', compact('tasksResult'));
    }

    private function correctMobileAndEmail($tasks, $fix = false)
    {
        $tasksResult = [];
        foreach ($tasks as $task) {
            $tasksResult[$task->id] = [
                'oldMobile' => $task->mobile,
                'oldEmail' => $task->email,
                'newMobile' => to_english(trim($task->mobile)),
                'newEmail' => to_english(trim($task->email))
            ];
            $mobile = $tasksResult[$task->id]['newMobile'];
            if(strStartsWith($mobile, '+98')){
                $mobile = str_replace('+98', '0', $mobile);
                $tasksResult[$task->id]['newMobile'] =$mobile;
            }

            if(strStartsWith($mobile, '00')){
                $mobile = str_replace('00', '+', $mobile);
                $tasksResult[$task->id]['newMobile'] =$mobile;
            }

            if(!strStartsWith($mobile, '+')){
                if(!preg_match("/(\+98|0)?9\d{9}/", $mobile))
                {
                    $tasksResult[$task->id] = [
                        'oldMobile' => $task->mobile,
                        'description' => 'does not match with iranian mobile number',
                        'newMobile' => $mobile,
                    ];

                    $tasksResult[$task->id]['oldMobile'] = $task->mobile;
                    $tasksResult[$task->id]['description'] = 'does not match with iranian mobile number';
                    $tasksResult[$task->id]['newMobile'] = $mobile;
                }elseif(preg_match("/(\+98|0)?9\d{9}/", $mobile) and strlen($mobile) != 11){
                }

                if(!strStartsWith($mobile, '0'))
                {
                    if(strlen('0' . $mobile) == 11){
                        $mobile = '0' . $mobile;

                        $tasksResult[$task->id]['oldMobile'] = $task->mobile;
                        $tasksResult[$task->id]['description'] ='does not match with iranian mobile number';
                        $tasksResult[$task->id]['newMobile'] = $mobile;
                    }
                }
            }

            if($fix == true){
                Task::find($task->id)->update([
                    'mobile' => $tasksResult[$task->id]['newMobile'],
                    'email' => $tasksResult[$task->id]['newEmail'],
                ]);
            }
        }

        return $tasksResult;
    }
}
