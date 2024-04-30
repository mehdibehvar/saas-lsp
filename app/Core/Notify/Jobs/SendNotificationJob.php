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

namespace App\Core\Notify\Jobs;

use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\Notify\Enums\NotificationRecipientStatus;
use App\Core\Notify\Exceptions\NotifStatusInvalidForSendException;
use App\Core\Notify\Services\Notification\NotificationSender;
use App\Core\Notify\Services\Notification\StatusUpdater;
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

    public function __construct(
        private readonly NotificationRecipient $notificationRecipient,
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
        if (! $this->isStatusValid()) {
            throw new NotifStatusInvalidForSendException();
        }

        $statusUpdater = app(StatusUpdater::class);

        try {
            $template = $this->notificationRecipient->template;
            NotificationSender::channel($this->notificationRecipient->item->channel->value)
                ->send($this->notificationRecipient, $template);
            $statusUpdater->toSent($this->notificationRecipient->id);
        } catch (\Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
            $statusUpdater->toFailed($this->notificationRecipient->id, $e->getMessage());
        }
    }

    public function isStatusValid(): bool
    {
        return \in_array(
            $this->notificationRecipient->status,
            [NotificationRecipientStatus::TRYING_TO_SEND, NotificationRecipientStatus::QUEUED, NotificationRecipientStatus::INIT],
            true
        );
    }
}
