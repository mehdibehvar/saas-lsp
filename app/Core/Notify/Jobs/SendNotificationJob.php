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

use App\Core\Notify\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Exceptions\NotifStatusInvalidForSendException;
use App\Core\Notify\Notifications\SendNotification;
use App\Core\Notify\Services\NotificationsUserService\NotificationUserService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly NotificationUser $notificationUser,
        private readonly BaseNotificationTemplate $template
    ) {
        $this->onQueue('send-notification');
    }

    /**
     * Execute the job.
     *
     * @throws \Exception
     */
    public function handle(): void
    {
        if (!\in_array(
            $this->notificationUser->status,
            [NotificationStatus::TRYING_TO_SEND, NotificationStatus::INIT],
            true
        )) {
            throw new NotifStatusInvalidForSendException();
        }

        $notifUserService = app(NotificationUserService::class);

        try {
            $notifUserService->setQueuedStatus($this->notificationUser->id);
            $template = $this->template->setUser($this->notificationUser->user);

            SendNotification::channel($this->notificationUser->notification->type->name)
                ->send($this->notificationUser, $template)
            ;

            $notifUserService->setSendStatus($this->notificationUser->id);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
            $notifUserService->setFailedStatus($this->notificationUser->id, $exception->getMessage());
        }
    }
}
