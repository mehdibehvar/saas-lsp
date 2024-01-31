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

use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Exceptions\NotifStatusInvalidForSendException;
use App\Core\Notify\Services\Notifications\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notifications\NotificationSender;
use App\Core\Notify\Services\Notifications\StatusManager;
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
     * @throws NotifStatusInvalidForSendException
     */
    public function handle(): void
    {
        if (!$this->isStatusValid()) {
            throw new NotifStatusInvalidForSendException();
        }

        $statusManager = app(StatusManager::class);

        try {
            $template = $this->template->setUser($this->notificationUser->user);
            NotificationSender::channel($this->notificationUser->notification->type->name)
                ->send($this->notificationUser, $template)
            ;
            $statusManager->setSendStatus($this->notificationUser->id);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
            $statusManager->setFailedStatus($this->notificationUser->id, $exception->getMessage());
        }
    }

    public function isStatusValid(): bool
    {
        return \in_array(
            $this->notificationUser->status,
            [NotificationStatus::TRYING_TO_SEND, NotificationStatus::QUEUED, NotificationStatus::INIT],
            true
        );
    }
}
