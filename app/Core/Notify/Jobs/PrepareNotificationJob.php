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

namespace App\Core\Notify\Jobs;

use App\Core\Notify\DTOs\AnonymousNotification as AnonymousNotificationDto;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\DTOs\NotificationTiming;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Entities\NotificationItem;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationUserStatus;
use App\Core\Notify\Services\Notification\StatusUpdater;
use App\Core\Notify\Utilities\QueueNotification;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection as BaseCollection;

class PrepareNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private readonly Notification $notification,
        private readonly NotificationItem $notificationItem,
        private readonly NotificationData $notificationData,
    ) {
        $this->onQueue('prepare-notification');
    }

    public function handle(): void
    {
        $notifiers = $this->getNotifiers();
        if ($notifiers->isEmpty()) {
            return;
        }
        $this->notificationItem->notifiers()->createMany($notifiers);
        $this->createQueueForNotifiers($this->notificationItem->notifiers);
    }

    public function addNotifier(BaseCollection $notifiers, AnonymousNotificationDto $user, ?Carbon $sendAt = null): void
    {
        if ($this->existsNotifier($user)) {
            return;
        }
        $notifiers->add([
            'notification_id' => $this->notification->id,
            'user_id'         => $user->getUserId(),
            'email'           => $user->getEmail(),
            'mobile'          => $user->getMobile(),
            'status'          => NotificationUserStatus::INIT,
            'template'        => $this->notificationData->getChannelTemplate($this->notificationItem->channel),
            'send_at'         => $sendAt,
        ]);
    }

    public function existsNotifier(AnonymousNotificationDto $user): bool
    {
        return NotificationUser::query()
            ->where('notification_id', '=', $this->notification->id)
            ->where('notification_item_id', '=', $this->notificationItem->id)
            ->where('user_id', '=', $user->getUserId())
            ->where('email', '=', $user->getEmail())
            ->where('mobile', '=', $user->getMobile())
            ->exists()
        ;
    }

    private function createQueueForNotifiers(Collection $notifiers): void
    {
        $statusUpdater = app(StatusUpdater::class);

        $notifiers
            ->each(static function (NotificationUser $notificationUser) use ($statusUpdater): void {
                if (null !== $notificationUser->send_at && $notificationUser->send_at > now()) {
                    return;
                }
                QueueNotification::createAQueue($statusUpdater, $notificationUser);
            })
        ;
    }

    private function getNotifiers(): BaseCollection
    {
        $users     = $this->notificationData->getUsers();
        $notifiers = collect();
        if (empty($users)) {
            return $notifiers;
        }

        $timing = $this->notificationData->getTiming();

        if (null === $timing) {
            foreach ($users as $user) {
                $this->addNotifier($notifiers, $user);
            }

            return $notifiers;
        }
        $this->schedule($notifiers, $timing, $users);

        return $notifiers;
    }

    private function schedule(object $notifiers, NotificationTiming $timing, array $users): void
    {
        $bundle        = $timing->getBundle();
        $sendAt        = $timing->getSendAt();
        $bundleUserIds = array_chunk($users, $bundle->getSize());

        foreach ($bundleUserIds as $itemUserIds) {
            foreach ($itemUserIds as $userId) {
                $this->addNotifier($notifiers, $userId, $sendAt);
            }
            $sendAt = clone $sendAt;
            $sendAt->addSeconds($bundle->getDelay());
            var_dump($itemUserIds);
        }
    }
}
