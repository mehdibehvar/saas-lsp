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

namespace App\Core\Notify\Http\Controllers\API\V1\Admin;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Http\Requests\Admin\StoreNotificationRequest;
use App\Core\Notify\Http\Resources\API\V1\NotificationResource;
use App\Core\Notify\Repositories\NotificationRepository;
use App\Core\Notify\Services\Notifications\NotificationCreator;
use App\Core\Notify\Services\Notifications\Templates\GeneralEmailNotificationTemplate;
use App\Core\Notify\Services\Notifications\Templates\GeneralInAppNotificationTemplate;
use App\Core\Notify\Services\Notifications\Templates\GeneralSMSNotificationTemplate;
use App\Core\Notify\Services\Notifications\Templates\GeneralTelegramNotificationTemplate;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminNotificationController
{
    public function __construct(
        private readonly NotificationRepository $notifyRepository,
        private readonly NotificationCreator    $notifyService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $notifications = $this->notifyRepository->withCount('notifiers')->pagination();

        return NotificationResource::collection($notifications);
    }

    public function show(int|string $notificationId)
    {
        $notification = $this->notifyRepository->withCount('notifiers')->find($notificationId);

        return NotificationResource::make($notification);
    }

    public function store(StoreNotificationRequest $request)
    {
        $getGeneralTemplate = match (strtoupper($request->type)) {
            NotificationType::EMAIL->name    => new GeneralEmailNotificationTemplate(),
            NotificationType::SMS->name      => new GeneralSMSNotificationTemplate(),
            NotificationType::INAPP->name    => new GeneralInAppNotificationTemplate(),
            NotificationType::TELEGRAM->name => new GeneralTelegramNotificationTemplate()
        };

        $getGeneralTemplate->setMessages($request->messages);
        $notificationDto = (new NotificationDto($getGeneralTemplate))
            ->setTitle($request->title)
            ->setSubject($request->subject)
            ->setType($request->type)
            ->setUsers($request->users)
        ;

        $notification = $this->notifyService->create($notificationDto);

        return NotificationResource::make($notification);
    }

    public function destroy(int|string $notificationId)
    {
        /** @var Notification $notification */
        $notification = $this->notifyRepository->find($notificationId);

        if ($notification->success_count) {
            return JsonResponse::forbidden('امکان حذف نوتیفیکیشن به علت وجود پیام ارسال شده نمی باشد.');
        }

        if ($this->notifyRepository->delete($notification->id)) {
            return JsonResponse::success('عملیات با موفقیت انجام شد.');
        }

        return JsonResponse::error('درخواست شما با خطا مواجه شد.');
    }
}
