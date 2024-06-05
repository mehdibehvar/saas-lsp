<?php

declare(strict_types=1);

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Notifications\FollowupNotification;
use App\Core\BPMS\Validators\FollowupReferValidator;
use App\Core\BPMS\Validators\FollowupSendMessageValidator;
use App\Core\BPMS\Validators\FollowupValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\DTOs\CouponEntitiesDTO;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Validators\CouponValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class FollowupController
{
    public function store(Task $task, Request $request)
    {
        $validator = FollowupValidator::validateOrFail($request->all());
        $nextFollowupDate = $validator->get('next_followup_date');
        $nextFollowupDate = $nextFollowupDate !== null ? Carbon::parse($nextFollowupDate) : null;
        $followupDTO = new FollowupDTO(FollowupType::Followup);
        $followupDTO->creatorId = UserService::userId();
        $followupDTO->stateId = $validator->get('state');
        $followupDTO->result = $validator->get('result');
        $followupDTO->channel = FollowupChannel::from($validator->get('channel'));
        $followupDTO->successProbability = SuccessProbability::from($validator->get('success_probability'));
        $followupDTO->nextFollowupDate = $nextFollowupDate;
        $followup = $task->prepareFollowup($followupDTO);
        $followup->save();

        $task->priority = $validator->get('priority', $task->priority);
        $task->failure_reason_id = $validator->get('failureReason');
        $task->save();

        return JsonResponse::success('پیگیری با موفقیت ثبت شد.');
    }

    public function refer(Task $task, Request $request)
    {
        $validator = FollowupReferValidator::validateOrFail($request->all());

        $followupDTO = new FollowupDTO(FollowupType::Refer);
        $followupDTO->creatorId = UserService::userId();
        $followupDTO->result = $validator->get('result');
        $followupDTO->successProbability = SuccessProbability::from($validator->get('success_probability'));
        $followupDTO->nextFollowupDate = Carbon::parse($validator->get('next_followup_date'));
        $followupDTO->stateId = $validator->get('state');
        $followupDTO->referToId = $validator->get('refer_to_id');
        $followup = $task->prepareFollowup($followupDTO);
        $followup->save();

        $task->priority = $validator->get('priority', $task->priority);
        $task->owner_id = $validator->get('refer_to_id');
        $task->failure_reason_id = $validator->get('failureReason');
        $task->save();

        return JsonResponse::success('پیگیری با موفقیت ثبت شد.');
    }

    public function coupon(Task $task, Coupon $coupon, Request $request)
    {
        $validator = CouponValidator::validateOrFail($request->all());
        $user = UserService::user();
        $expiresAt = $validator->get('expires_at');
        $expiresAt = $expiresAt ? Carbon::parse($expiresAt) : null;
        $data = new CouponData(
            $user->id,
            $validator->get('label'),
            CouponType::from($validator->get('type')),
            $validator->get('value'),
            $validator->get('capacity'),
            $coupon->available_count ?? $validator->get('capacity'),
        );
        $data
            ->setExpiresAt($expiresAt)
            ->setMinCartPrice($validator->get('min_cart_price'))
            ->setOwnerType($task->getMorphClass())
            ->setOwnerId($task->id)
            ->setLimitPerUser($validator->get('limit_per_user'));

        $couponData = $data->toArray();
        $coupon = Coupon::query()
            ->updateOrCreate(
                ['label' => $data->label],
                $couponData
            );
        $couponEntitiesData = CouponEntitiesDTO::fromRequest($request, $coupon->id);
        CouponEntity::sync($coupon, $couponEntitiesData);

        $followupDTO = new FollowupDTO(FollowupType::Coupon);
        $followupDTO->creatorId = $user->id;
        $followupDTO->result = sprintf('کد تخفیف %s برای کاربر ثبت شد.', $coupon->label);
        $followup = $task->prepareFollowup($followupDTO);
        $followup->save();

        return JsonResponse::success('کد تخفیف با موفقیت ثبت شد.');
    }

    public function sendMessage(Task $task, Request $request)
    {
        $validator = FollowupSendMessageValidator::validateOrFail($request->all());
        $followupDTO = new FollowupDTO(FollowupType::Notice);
        $followupDTO->creatorId = UserService::userId();
        $followupDTO->channel = FollowupChannel::from($validator->get('channel'));
        $followupDTO->payload->addItem('content', $validator->get('content'));
        $followupDTO->payload->addItem('email_title', $validator->get('email_title'));
        $followup = $task->prepareFollowup($followupDTO);
        $followup->save();

        if (in_array($followup->channel, [FollowupChannel::Sms, FollowupChannel::Email], true)) {
            $this->sendNotification($followup);
        }

        if (in_array($followup->channel, [FollowupChannel::Telegram, FollowupChannel::Whatsapp], true)) {
            // TODO: Generate Application url.
        }

        return JsonResponse::success('پیام ارسال شد.');
    }

    private function sendNotification(Followup $followup): void
    {
        if ($followup->task->user) {
            Notification::send($followup->task->user, new FollowupNotification($followup));
        } elseif ($followup->channel === FollowupChannel::Email && $followup->task->email) {
            Notification::route('mail', $followup->task->email)
                ->notify(new FollowupNotification($followup));
        } elseif ($followup->channel === 'mobile' && $followup->task->mobile) {
            Notification::route('sms', $followup->task->mobile)
                ->notify(new FollowupNotification($followup));
        }
    }
}
