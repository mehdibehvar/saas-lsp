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

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Http\Requests\CreateFollowupRequest;
use App\Core\BPMS\Http\Requests\FollowupSendMessageRequest;
use App\Core\BPMS\Mappers\FollowupMapper;
use App\Core\BPMS\Services\CreateFollowup;
use App\Core\BPMS\Services\FollowupNoticeSender;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\OrNull;
use App\Modules\SalesFlow\Cart\Exceptions\Business\CouponException;
use App\Modules\SalesFlow\Cart\Mappers\CouponMapper;
use App\Modules\SalesFlow\Cart\Services\CouponService;
use App\Modules\SalesFlow\Cart\Validators\CouponValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FollowupController
{
    public function create(
        Task $task,
        CreateFollowupRequest $request,
        CreateFollowup $createFollowup
    ) {
        $priority = $request->get('priority');

        DB::beginTransaction();

        try {
            $followupData = FollowupMapper::mapRequestToFollowup($request, $task);
            $createFollowup->execute($followupData);

            $task->priority          = $priority ? TaskPriority::from($priority) : $task->priority;
            $task->owner_id          = (int) $request->get('refer_to_id');
            $task->failure_reason_id = OrNull::intOrNull($request->get('failureReason'));
            if (FollowupType::Refer === $followupData->type) {
                $task->pinned = true;
            }
            $task->save();

            if ($request->has('notice_toggle')) {
                $noticeData = FollowupMapper::mapRequestToNotice($request, $task);
                $notice     = $createFollowup->execute($noticeData);
                resolve(FollowupNoticeSender::class)->send($notice);
            }
            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), compact('exception'));

            return JsonResponse::error('پیگیری شما ثبت نشد، لطفا بعدا تلاش کنید.');
        }

        return JsonResponse::success(
            trans('bpms::success-messages.followup_created')
        );
    }

    public function coupon(
        Task $task,
        Request $request,
        CreateFollowup $createFollowup
    ) {
        CouponValidator::validateOrFail($request->all());

        DB::beginTransaction();

        try {
            $couponData = CouponMapper::mapRequestToDTO($request, $task);
            $coupon     = resolve(CouponService::class)->create($couponData);

            $followupData = FollowupMapper::mapRequestToCouponFollowup($request, $task, $coupon);
            $createFollowup->execute($followupData);

            $noticeData = FollowupMapper::mapRequestToCouponNotice($request, $task, $coupon);
            $notice     = $createFollowup->execute($noticeData);
            resolve(FollowupNoticeSender::class)->send($notice);
            DB::commit();
        } catch (CouponException $exception) {
            DB::rollBack();

            return JsonResponse::unprocessableEntity($exception->getMessage());
        } catch (\Throwable $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), compact('exception'));

            return JsonResponse::error('اطلاعیه مورد نظر ارسال نشد، لطفا بعدا تلاش کنید');
        }

        return JsonResponse::success(
            trans('bpms::success-messages.followup_created')
        );
    }

    public function sendMessage(
        Task $task,
        FollowupSendMessageRequest $request,
        CreateFollowup $createFollowup
    ) {
        DB::beginTransaction();

        try {
            $noticeData = FollowupMapper::mapRequestToNotice($request, $task);
            $notice     = $createFollowup->execute($noticeData);
            resolve(FollowupNoticeSender::class)->send($notice);
            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), compact('exception'));

            return JsonResponse::error('اطلاعیه مورد نظر ارسال نشد، لطفا بعدا تلاش کنید');
        }

        return JsonResponse::success(
            trans('bpms::success-messages.followup_created')
        );
    }
}
