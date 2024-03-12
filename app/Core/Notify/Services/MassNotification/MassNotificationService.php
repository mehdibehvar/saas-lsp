<?php

declare(strict_types=1);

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

namespace App\Core\Notify\Services\MassNotification;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\TextVariableInjector;
use App\Core\Notify\DTOs\AnonymousNotification as AnonymousNotificationDto;
use App\Core\Notify\DTOs\MassNotificationData;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\Entities\MassNotification as MassNotificationModel;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Repositories\MassNotificationRepository;
use App\Core\Notify\Services\MassNotification\Exceptions\MassException;
use App\Core\Notify\Services\Notification\NotificationCreator;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\User\Facades\UserService;
use Illuminate\Support\Facades\Log;

/**
 * @property array<integer> $userIds
 */
class MassNotificationService
{
    public function __construct(
        private readonly MassNotificationData $massData,
        private readonly NotificationContent  $content,
    ) {
    }

    /**
     * @throws MassException
     */
    public function handle(MassNotificationModel $massNotification): MassNotificationModel
    {
        $userFinder = new UserFinder($this->massData->getSendTo(), $this->massData->getRejectFor());
        $userInfo = $userFinder->getUserInfo($this->content);
        if (0 === count($userInfo)) {
            throw MassException::noRecipientFound();
        }

        dd($userInfo);
        $userIds = [];
       foreach ($userInfo as $user){
           if($user['id'] == null) {
               $inputs = [
                   NotificationChannel::EMAIL->value => $user['email'],
                   NotificationChannel::SMS->value => $user['mobile'],
               ];
               try {
                   AnonymousNotification::sendNow(
                       new AnonymousNotificationDto($this->content, $inputs)
                   );
               } catch (MassException $e) {
                   Log.info("This notification did't send properly.Due to ".$e->getMessage());
               }
           }else {
               array_push($userIds,$user['id']);
           }
       }

        $notificationData = (new NotificationData($this->content, $userIds, NotificationType::Mass))
            ->setTiming($this->massData->getTiming());


        if ($massNotification->exists) {
            $notification = $massNotification->notification;
        }

        $notificationModel = resolve(NotificationCreator::class)
            ->handle($notificationData, $notification ?? null);

        return $this->store($notificationModel, $massNotification);
    }

    protected function store($notificationModel, MassNotificationModel $massNotification): MassNotificationModel
    {
        dd("fdf");
        $massRepo = resolve(MassNotificationRepository::class);
        $bundle = $this->massData->getTiming()?->getBundle();
        $data = [
            'creator_id' => $massNotification->creator_id ?? UserService::userId(),
            'notification_id' => $notificationModel->id,
            'send_to' => $this->massData->getSendTo()->toArray(),
            'reject_for' => $this->massData->getRejectFor()->toArray(),
            'type' => $this->massData->getTiming()->getType(),
            'send_group_count' => $bundle->getSize() ?? 100,
            'send_group_delay' => $bundle->getDelay() ?? 0,
            'start_at' => $this->massData->getTiming()->getSendAt(),
        ];

        if ($massNotification->exists) {
            return $massRepo->update($data, $massNotification->id);
        }
        return $massRepo->create($data);
    }
}
