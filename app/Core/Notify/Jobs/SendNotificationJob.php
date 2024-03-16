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
use App\Core\Notify\Enums\NotificationUserStatus;
use App\Core\Notify\Exceptions\NotifStatusInvalidForSendException;
use App\Core\Notify\Services\Notification\NotificationSender;
use App\Core\Notify\Services\Notification\StatusUpdater;
use Exception;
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
        private readonly NotificationUser $notifyUser,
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

        $statusUpdater = app(StatusUpdater::class);
        try {
            $template = $this->notifyUser->template;
            $template = $template->setUser(array('id'=>$this->notifyUser->user_id,
                                            'mobile'=>$this->notifyUser->mobile,
                                            'email'=>$this->notifyUser->email));
            NotificationSender::channel($this->notifyUser->item->channel->value)
                ->send($this->notifyUser, $template);
            $statusUpdater->toSent($this->notifyUser->id);
        } catch (Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
            $statusUpdater->toFailed($this->notifyUser->id, $e->getMessage());
        }
    }

    public function isStatusValid(): bool
    {
        return \in_array(
            $this->notifyUser->status,
            [NotificationUserStatus::TRYING_TO_SEND, NotificationUserStatus::QUEUED, NotificationUserStatus::INIT],
            true
        );
    }
}
