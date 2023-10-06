<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Notifications\FollowupNotification;
use App\Core\BPMS\Validators\FollowupValidator;
use App\Core\BPMS\Validators\FollowupReferValidator;
use App\Core\BPMS\Validators\FollowupSendMessageValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Validators\CouponValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class FollowupController
{
    public function store(Task $task, Request $request)
    {
        $validator = FollowupValidator::validateOrFail($request->all());
        $followupDTO = new FollowupDTO(
            UserService::userId(),
            FollowupType::Followup,
            $validator->get('result'),
            FollowupChannel::from($validator->get('channel')),
            SuccessProbability::from($validator->get('success_probability')),
            Carbon::parse($validator->get('next_followup_date')),
            $validator->get('state'),
        );
        $task->prepareFollowup($followupDTO)->save();
        $task->priority = $validator->get('priority', $task->priority);
        $task->save();

        return JsonResponse::success('پیگیری با موفقیت ثبت شد.');
    }

    public function refer(Task $task, Request $request)
    {
        $validator = FollowupReferValidator::validateOrFail($request->all());
        $followupDTO = new FollowupDTO(
            UserService::userId(),
            FollowupType::Refer,
            $validator->get('result'),
            null,
            SuccessProbability::from($validator->get('success_probability')),
            Carbon::parse($validator->get('next_followup_date')),
            $validator->get('state'),
            $validator->get('refer_to_id'),
        );
        $task->prepareFollowup($followupDTO)->save();
        $task->priority = $validator->get('priority', $task->priority);
        $task->owner_id = $validator->get('refer_to_id');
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
        $followupDTO = new FollowupDTO(
            $user->id,
            FollowupType::Coupon,
            sprintf('کد تخفیف %s برای کاربر ثبت شد.', $coupon->label),
        );
        $task->prepareFollowup($followupDTO)->save();

        return JsonResponse::success('کد تخفیف با موفقیت ثبت شد.');
    }

    public function sendMessage(Task $task, Request $request)
    {
        $validator = FollowupSendMessageValidator::validateOrFail($request->all());
        $followupDTO = new FollowupDTO(
            UserService::userId(),
            FollowupType::Notice,
            null,
            FollowupChannel::from($validator->get('channel')),
            null,
            null,
            null,
            null,
            $validator->only(['content', 'email_title']),
        );
        $followup = $task->prepareFollowup($followupDTO);
        $followup->save();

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
