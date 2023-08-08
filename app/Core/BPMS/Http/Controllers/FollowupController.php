<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Notifications\FollowupNotification;
use App\Core\BPMS\Validators\FollowupValidator;
use App\Core\BPMS\Validators\FollowupReferValidator;
use App\Core\BPMS\Validators\FollowupSendMessageValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Validators\CouponValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class FollowupController
{
    public function store(Task $task, Followup $followup, Request $request)
    {
        $validator = FollowupValidator::validateOrFail($request->all());
        $data = $validator->only([
            'success_probability', 'next_followup_date',
            'channel', 'state', 'result',
        ]);

        $followup->created_by = UserService::userId();
        $followup->task_id = $task->id;
        $followup->current_state_id = $task->state_id;
        $followup->next_state_id = $data['state'];
        $followup->type = FollowupType::Followup;
        $followup->success_probability = $data['success_probability'];
        $followup->next_followup_date = $data['next_followup_date'];
        $followup->channel = $data['channel'];
        $followup->result = $data['result'];
        $followup->save();

        return JsonResponse::success('پیگیری با موفقیت ثبت شد.');
    }

    public function refer(Task $task, Followup $followup, Request $request)
    {
        $validator = FollowupReferValidator::validateOrFail($request->all());
        $data = $validator->only([
            'refer_to_id', 'state', 'result',
            'next_followup_date', 'success_probability',
        ]);

        $followup->created_by = UserService::userId();
        $followup->task_id = $task->id;
        $followup->current_state_id = $task->id;
        $followup->next_state_id = $data['state'];
        $followup->type = FollowupType::Refer;
        $followup->next_followup_date = $data['next_followup_date'];
        $followup->success_probability = $data['success_probability'];
        $followup->result = $data['result'];
        $followup->save();

        if ($followup->next_state_id != $task->state_id) {
            $task->state_id = $followup->next_state_id;
            $task->save();
        }

        return JsonResponse::success('پیگیری با موفقیت ثبت شد.');
    }

    public function coupon(Task $task, Followup $followup, Coupon $coupon, Request $request)
    {
        $validator = CouponValidator::validateOrFail($request->all());
        $user = UserService::user();
        $data = $validator->only([
            'label', 'type', 'value', 'capacity',
            'is_grouped', 'expires_at', 'user_id',
            'applicable_entities', 'must_have_entities',
            'applicable_users', 'apply_separately_to_all',
            'available_count', 'min_cart_price', 'source',
        ]);

        $coupon = Coupon::storeCoupon($data, $user, $coupon);
        $followup->created_by = $user->id;
        $followup->task_id = $task->id;
        $followup->current_state_id = $task->state_id;
        $followup->next_state_id = $task->state_id;
        $followup->type = FollowupType::Coupon;
        $followup->result = "کد تخفیف $coupon->label برای کاربر ثبت شد.";
        $followup->save();

        return JsonResponse::success('کد تخفیف با موفقیت ثبت شد.');
    }

    public function sendMessage(Task $task, Followup $followup, Request $request)
    {
        $validator = FollowupSendMessageValidator::validateOrFail($request->all());
        $data = $validator->only([
            'content_app', 'content_telegram', 'mail_title',
            'channels', 'content_sms', 'content_mail',
        ]);

        $followup->created_by = UserService::userId();
        $followup->task_id = $task->id;
        $followup->current_state_id = $task->state_id;
        $followup->next_state_id = $task->state_id;
        $followup->type = FollowupType::Notice;
        $followup->payload = $data;
        $followup->save();

        if ($followup->task->user) {
            Notification::send($followup->task->user, new FollowupNotification($followup));
        } elseif (in_array('mail', $data['channels']) && $followup->task->email) {
            Notification::route('mail', $followup->task->email)
                ->notify(new FollowupNotification($followup));
        } elseif (in_array('mobile', $data['channels']) && $followup->task->mobile) {
            Notification::route('sms', $followup->task->mobile)
                ->notify(new FollowupNotification($followup));
        }

        return JsonResponse::success('پیام ارسال شد.');
    }
}
