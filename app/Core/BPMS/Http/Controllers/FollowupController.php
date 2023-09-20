<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Notifications\FollowupNotification;
use App\Core\BPMS\Validators\FollowupValidator;
use App\Core\BPMS\Validators\FollowupReferValidator;
use App\Core\BPMS\Validators\FollowupSendMessageValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Validators\CouponValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class FollowupController
{
    public function store(Task $task, Request $request)
    {
        $validator = FollowupValidator::validateOrFail($request->all());
        $data = $validator->only([
            'success_probability', 'next_followup_date',
            'channel', 'state', 'result', 'priority',
        ]);

        $followup = Followup::new($task, FollowupType::Followup, $data, UserService::userId());

        $task->state_id = $followup->next_state_id;
        $task->priority = $data['priority'] ?? $task->priority;
        $task->save();

        return JsonResponse::success('پیگیری با موفقیت ثبت شد.');
    }

    public function refer(Task $task, Request $request)
    {
        $validator = FollowupReferValidator::validateOrFail($request->all());
        $data = $validator->only([
            'refer_to_id', 'state', 'result', 'priority',
            'next_followup_date', 'success_probability',
        ]);

        $followup = Followup::new($task, FollowupType::Refer, $data, UserService::userId());

        $task->state_id = $followup->next_state_id;
        $task->priority = $data['priority'] ?? $task->priority;
        $task->owner_id = $data['refer_to_id'];
        $task->save();

        return JsonResponse::success('پیگیری با موفقیت ثبت شد.');
    }

    public function coupon(Task $task, Coupon $coupon, Request $request)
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
        Followup::new(
            $task, FollowupType::Coupon,
            ['result' => "کد تخفیف $coupon->label برای کاربر ثبت شد."],
            $user->id
        );

        return JsonResponse::success('کد تخفیف با موفقیت ثبت شد.');
    }

    public function sendMessage(Task $task, Request $request)
    {
        $validator = FollowupSendMessageValidator::validateOrFail($request->all());
        $data = [
            'channel' => $validator->get('channel'),
            'payload' => $validator->only(['content', 'email_title'])
        ];

        $followup = Followup::new($task, FollowupType::Notice, $data, UserService::userId());

        if (in_array($followup->channel, [FollowupChannel::Sms, FollowupChannel::Email])) {
            $this->sendNotification($followup);
        }

        if (in_array($followup->channel, [FollowupChannel::Telegram, FollowupChannel::Whatsapp])) {
            // TODO: Generate Application url.
        }

        return JsonResponse::success('پیام ارسال شد.');
    }

    private function sendNotification(Followup $followup): void
    {
        if ($followup->task->user) {
            Notification::send($followup->task->user, new FollowupNotification($followup));
        } elseif ($followup->channel == FollowupChannel::Email && $followup->task->email) {
            Notification::route('mail', $followup->task->email)
                ->notify(new FollowupNotification($followup));
        } elseif ($followup->channel == 'mobile' && $followup->task->mobile) {
            Notification::route('sms', $followup->task->mobile)
                ->notify(new FollowupNotification($followup));
        }
    }
}
