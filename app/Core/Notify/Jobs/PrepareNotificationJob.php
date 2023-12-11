<?php

namespace App\Core\Notify\Jobs;

use App\Core\User\Entities\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Services\NotificationsUserService\NotificationUserService;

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
        private readonly NotificationDto $notificationDto
    ) {
        $this->onQueue('prepare-notification');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $users = $this->notificationDto->isForAllUsers() ?
            User::query()->pluck('id')->toArray() :
            $this->notificationDto->getUsers();

        $usersNotification = collect();

        foreach ($users as $userId) {
            $usersNotification->add([
                'user_id' => $userId,
                'status'  => NotificationStatus::INIT,
            ]);
        }

        $notifUserService = app(NotificationUserService::class);
        $this->notification->notifiers()->createMany($usersNotification);
        $this->notification
            ->notifiers
            ->each(function (NotificationUser $notificationUser) use ($notifUserService): void {
                $notifUserService->setTemplate($notificationUser->id, $this->notificationDto->getTemplate());
                SendNotificationJob::dispatch($notificationUser, $this->notificationDto->getTemplate());
            })
        ;
    }
}
