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

use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Services\InstantNotify\DTOs\TimingDto;
use App\Core\Notify\Services\Notifications\StatusManager;
use App\Core\Notify\Utilities\QueueNotification;
use App\Core\User\Entities\User;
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

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly Notification $notification,
        private readonly NotificationDto $notificationDto,
        private readonly ?TimingDto $timing = null,
    ) {
        $this->onQueue('prepare-notification');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $userIds = $this->notificationDto->isForAllUsers() ?
            User::query()->pluck('id')->toArray() :
            $this->notificationDto->getUsers();

        $notifiers = $this->getNotifiers($userIds);
        $this->notification->notifiers()->createMany($notifiers);
        $this->createQueueForNotifiers($this->notification->notifiers);
    }

    public function addNotifier(BaseCollection $notifiers, int $userId, ?Carbon $sendAt = null): void
    {
        $notifiers->add([
            'user_id'  => $userId,
            'status'   => NotificationStatus::INIT,
            'template' => $this->notificationDto->getTemplate(),
            'send_at'  => $sendAt,
        ]);
    }

    private function createQueueForNotifiers(Collection $notifiers): void
    {
        $statusManager = app(StatusManager::class);
        $notifiers
            ->each(static function (NotificationUser $notificationUser) use ($statusManager): void {
                if (null !== $notificationUser->send_at && $notificationUser->send_at > now()) {
                    return;
                }
                QueueNotification::createAQueue($statusManager, $notificationUser);
            })
        ;
    }

    private function getNotifiers(array $userIds): BaseCollection
    {
        $notifiers = collect();
        if (null === $this->timing) {
            foreach ($userIds as $userId) {
                $this->addNotifier($notifiers, (int)$userId);
            }

            return $notifiers;
        }

        $bundle        = $this->timing->getBundle();
        $sendAt        = $this->timing->getSendAt();
        $bundleUserIds = array_chunk($userIds, $bundle->getSize());
        foreach ($bundleUserIds as $itemUserIds) {
            foreach ($itemUserIds as $userId) {
                $this->addNotifier($notifiers, (int)$userId, $sendAt);
            }
            $sendAt = clone $sendAt;
            $sendAt->addSeconds($bundle->getDelay());
        }

        return $notifiers;
    }
}
