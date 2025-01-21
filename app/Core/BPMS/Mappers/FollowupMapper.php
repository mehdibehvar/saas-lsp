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

namespace App\Core\BPMS\Mappers;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\General\Utilities\OrNull;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FollowupMapper
{
    public static function mapDtoToEntity(Followup $followup, FollowupDTO $followupData): Followup
    {
        $followup->created_by          = $followupData->creatorId;
        $followup->task_id             = $followupData->task->id;
        $followup->current_state_id    = $followupData->task->state_id;
        $followup->next_state_id       = $followupData->stateId ?? $followupData->task->state_id;
        $followup->refer_to_id         = $followupData->referToId;
        $followup->type                = $followupData->type;
        $followup->next_followup_date  = $followupData->nextFollowupDate;
        $followup->success_probability = $followupData->successProbability;
        $followup->result              = $followupData->result;
        $followup->channel             = $followupData->channel;
        $followup->payload             = $followupData->payload;

        return $followup;
    }

    public static function mapRequestToFollowup(
        Request $request,
        Task $task,
    ): FollowupDTO {
        $referId                          = (int) $request->get('refer_to_id');
        $type                             = $task->owner_id !== $referId ? FollowupType::Refer : FollowupType::Followup;
        $followupData                     = new FollowupDTO($task, $type);
        $followupData->creatorId          = $request->user()->id;
        $followupData->stateId            = OrNull::intOrNull($request->get('state'));
        $followupData->referToId          = $task->owner_id !== $referId ? $referId : null;
        $followupData->result             = $request->get('result');
        $channel                          = $request->get('channel');
        $followupData->channel            = null !== $channel ? FollowupChannel::from($channel) : null;
        $followupData->successProbability = SuccessProbability::from(
            OrNull::intOrNull($request->get('success_probability'))
        );
        $nextFollowupDate               = $request->get('next_followup_date');
        $followupData->nextFollowupDate = null !== $nextFollowupDate ? Carbon::parse($nextFollowupDate) : null;

        return $followupData;
    }

    public static function mapRequestToNotice(
        Request $request,
        Task $task,
    ): FollowupDTO {
        $channel = $request->get('notice_channel') ?? $request->get('channel');
        $content = $request->get('notice_content') ?? $request->get('content');
        $followupDTO            = new FollowupDTO($task, FollowupType::Notice);
        $followupDTO->creatorId = $request->user()->id;
        $followupDTO->stateId  = OrNull::intOrNull($request->get('state'));
        $followupDTO->channel   = FollowupChannel::from($channel);
        $followupDTO->payload->addItem('content', $content);
        $followupDTO->payload->addItem('email_title', $request->get('email_title'));

        return $followupDTO;
    }

    public static function mapRequestToCouponFollowup(
        Request $request,
        Task $task,
        Coupon $coupon,
    ): FollowupDTO {
        $followupData            = new FollowupDTO($task, FollowupType::Coupon);
        $followupData->creatorId = $request->user()->id;
        $followupData->result    = trans(
            'bpms::followup-messages.coupon_followup_registered',
            [
                'label' => $coupon->label,
            ]
        );

        return $followupData;
    }

    public static function mapRequestToCouponNotice(
        Request $request,
        Task $task,
        Coupon $coupon,
    ): FollowupDTO {
        $noticeData            = new FollowupDTO($task, FollowupType::Notice);
        $noticeData->creatorId = $request->user()->id;
        $noticeData->result    = trans(
            'bpms::followup-messages.coupon_followup_notice_message',
            [
                'label'     => $coupon->label,
                'full_name' => $task->full_name ?? $task->user->full_name ?? '',
                'product'   => $task->entity_title,
            ]
        );
        $noticeData->channel = FollowupChannel::Sms;
        $noticeData->payload->addItem('content', $noticeData->result);

        return $noticeData;
    }
}
