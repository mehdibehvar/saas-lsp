<?php

namespace Modules\User\Http\Controllers\API\V1;

use App\Utilities\Lang;
use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\User\Entities\User;
use Modules\User\Entities\UserRequest;
use Modules\User\Enums\UserRequestType;
use Services\User\UserService;

class UserRequestsController extends Controller
{

    public function __construct(private readonly UserService $userService,
                                private readonly Lang        $lang)
    {
        $this->userService->canWithForbiddenPage(['marketing_agent', 'marketing_manager']);
    }

    public function addAndVerify(Request $request)
    {
        $user_id = $request->get('user_id', [null])[0];
        $plan_id = $request->get('plan_id', [null])[0];
        $type_value = $request->get('type', [null])[0];
        $expire_days = $request->get('expire_days', 7);
        $description = $request->get('description', null);
        $check = $request->get('check', 0);

        if (is_null($type_value) || is_null($user_id) || is_null($plan_id))
            return ResponseFactory::json("نوع درخواست یا کاربر و یا پلن پرداختی انتخابی نامعتبر است", 403);

        if (mb_strlen($description) < 5)
            return ResponseFactory::json("توضیحات درخواست را به صورت شفاف وارد نمایید", 403);

        if (!$check)
            return ResponseFactory::json("تیک تایید درخواست را نزده اید", 403);


        $plan = PaymentPlan::find($plan_id);
        $user = User::find($user_id);

        $type = ($plan->installment_count > 1) ? "اقساطی (" . $this->lang::toPersian($plan->installment_count) . " قسط)" : 'نقدی با تخفیف ویژه';
        $title = "ثبت نام $type  در دوره {$plan->product->title_short}";

        $type = UserRequestType::from($type_value);
        $userRequest = UserRequest::new($type, $user, $title, $description);
        $userRequest->markAsAccepted(User::find($this->userService->user()->id), "با درخواست شما برای $title موافقت شده است.");
        $userRequest->setProduct($plan->product);
        $userRequest->setPaymentPlan($plan_id, Carbon::now()->addDays($expire_days));
        $userRequest->save();

        return ResponseFactory::json('درخواست ثبت و تایید شد.');
    }
}
