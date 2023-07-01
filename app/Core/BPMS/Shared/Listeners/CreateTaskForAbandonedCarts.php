<?php

namespace App\Core\BPMS\Shared\Listeners;

use App\Modules\BPM\Listeners\AuthService;
use App\Modules\BPM\Listeners\Validation;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use Illuminate\Support\Carbon;
use App\Modules\BPM\DTOs\UserInfo;
use BPM\Shared\Entities\Task;
use BPM\Shared\Entities\Workflow\Workflow;
use BPM\Shared\Enums\Source;
use App\Core\BPMS\Shared\Enums\WorkflowStatePositionStatusType;
use function App\Modules\BPM\Listeners\to_persian_price;

class CreateTaskForAbandonedCarts
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $from = Carbon::now()->subHours(3);
        $to = Carbon::now()->subHours(1);

        # pending cart in -3 to -1 hours from now
        $groupedCarts = Cart::whereIn('status', [CartStatus::DRAFT(), CartStatus::PENDING()])->where('must_paid', '>', 100000)
            ->where('carts.created_at', '>', $from->toDateTimeString())->where('carts.created_at', '<', $to->toDateTimeString())
            ->get()->groupBy('user_id');

        $saleWorkflow = Workflow::find(1);
        $saleLeadPositionStatus = $saleWorkflow->states()->where('position_status', WorkflowStatePositionStatusType::START)->first();
        $count = 0;
        foreach ($groupedCarts as $group) {
            // each group for 1 owner
            $owner_id = Task::recommendProperOwnerId();
            $next_action_date = Task::recommendProperNextActionDate();
            foreach ($group as $cart) {
                # dont create task if mobile not exists
                if (!Validation::is_valid_mobile($cart->user->mobile))
                    continue;
                $userinfo = UserInfo::fromUser($cart->user_id);
                # dont create task if already exists
                if (Task::alreadyExists($cart->product_id, $userinfo))
                    continue;
                $task = Task::new($saleWorkflow, Source::ABANDONED_CART, AuthService::system_id(), $owner_id, $cart->product_id, $userinfo, $saleLeadPositionStatus);
                $task->cart_id = $cart->id;
                $task->next_action_date = $next_action_date;
                $payType = ($cart->campaign || $cart->paymentPlan->installment_count == 1) ? 'نقدی' : 'اقساطی';
                $payAmount = to_persian_price($cart->current_payment, true);
                $couponDetail = "";
                if ($cart->coupon_id)
                    $couponDetail = "<br>کوپن {$cart->coupon->label} با تخفیف " . to_persian_price($cart->coupon->amount, true, 0, 'ی')
                        . " روی سبد هست. (" . (($cart->coupon->creator) ? $cart->coupon->creator->firstname : 'سیستم') . " کوپن رو ساخته)";

                $task->description = "سبد خرید $payType با مبلغ $payAmount $couponDetail";
                $task->save();
                $count++;
            }
        }
    }
}
