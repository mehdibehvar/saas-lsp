<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Http\Requests\CreateFollowupRequest;
use App\Core\BPMS\Http\Requests\CreateReferFollowupRequest;
use App\Core\BPMS\Mappers\FollowupMapper;
use App\Core\BPMS\Notifications\FollowupNotification;
use App\Core\BPMS\Services\CreateFollowup;
use App\Core\BPMS\Validators\FollowupSendMessageValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\OrNull;
use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\DTOs\CouponEntitiesDTO;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Validators\CouponValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class FollowupController
{
    public function create(
        Task $task,
        CreateFollowupRequest $request,
        CreateFollowup $createFollowup
    ) {
        $followupData = FollowupMapper::requestMap($request, $task, Auth::user());
        $createFollowup->execute($followupData);

        $priority                = $request->get('priority');
        $task->priority          = $priority ? TaskPriority::from($priority) : $task->priority;
        $task->failure_reason_id = OrNull::intOrNull($request->get('failureReason'));
        $task->save();

        return JsonResponse::success(
            trans('bpms::success-messages.followup_created')
        );
    }

    public function refer(
        Task $task,
        CreateReferFollowupRequest $request,
        CreateFollowup $createFollowup
    ) {
        $followupData = FollowupMapper::requestMap(
            request: $request,
            task: $task,
            creator: Auth::user(),
            type: FollowupType::Refer
        );
        $createFollowup->execute($followupData);

        $task->priority          = $request->get('priority', $task->priority);
        $task->owner_id          = OrNull::intOrNull($request->get('refer_to_id'));
        $task->failure_reason_id = OrNull::intOrNull($request->get('failureReason'));
        $task->save();

        return JsonResponse::success(
            trans('bpms::success-messages.followup_created')
        );
    }

    public function coupon(
        Task $task,
        Coupon $coupon,
        Request $request,
        CreateFollowup $createFollowup
    ) {
        $validator = CouponValidator::validateOrFail($request->all());
        $user      = Auth::user();
        $expiresAt = $validator->get('expires_at');
        $expiresAt = $expiresAt ? Carbon::parse($expiresAt) : null;
        $data      = new CouponData(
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
            ->setLimitPerUser($validator->get('limit_per_user'))
        ;

        $couponData = $data->toArray();
        $coupon     = Coupon::query()
            ->updateOrCreate(
                [
                    'label' => $data->label,
                ],
                $couponData
            )
        ;
        $couponEntitiesData = CouponEntitiesDTO::fromRequest($request, $coupon->id);
        CouponEntity::sync($coupon, $couponEntitiesData);

        $followupDTO            = new FollowupDTO($task, FollowupType::Coupon);
        $followupDTO->creatorId = $user->id;
        $followupDTO->result    = trans('bpms::followup-messages.coupon_followup_registered', [
            'label' => $coupon->label,
        ]);
        $createFollowup->execute($followupDTO);

        return JsonResponse::success(
            trans('bpms::success-messages.followup_created')
        );
    }

    public function sendMessage(Task $task, Request $request, CreateFollowup $createFollowup)
    {
        $validator              = FollowupSendMessageValidator::validateOrFail($request->all());
        $followupDTO            = new FollowupDTO($task, FollowupType::Notice);
        $followupDTO->creatorId = Auth::id();
        $followupDTO->channel   = FollowupChannel::from($validator->get('channel'));
        $followupDTO->payload->addItem('content', $validator->get('content'));
        $followupDTO->payload->addItem('email_title', $validator->get('email_title'));
        $followup = $createFollowup->execute($followupDTO);

        if (\in_array($followup->channel, [FollowupChannel::Sms, FollowupChannel::Email], true)) {
            $this->sendNotification($followup);
        }

        if (\in_array($followup->channel, [FollowupChannel::Telegram, FollowupChannel::Whatsapp], true)) {
            // TODO: Generate Application url.
        }

        return JsonResponse::success(
            trans('bpms::success-messages.followup_created')
        );
    }

    private function sendNotification(Followup $followup): void
    {
        if ($followup->task->user) {
            Notification::send($followup->task->user, new FollowupNotification($followup));
        } elseif (FollowupChannel::Email === $followup->channel && $followup->task->email) {
            Notification::route('mail', $followup->task->email)
                ->notify(new FollowupNotification($followup))
            ;
        } elseif ('mobile' === $followup->channel && $followup->task->mobile) {
            Notification::route('sms', $followup->task->mobile)
                ->notify(new FollowupNotification($followup))
            ;
        }
    }
}
