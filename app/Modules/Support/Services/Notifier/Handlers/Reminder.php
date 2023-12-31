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

namespace App\Modules\Support\Services\Notifier\Handlers;

// TODO: Completed reminder after refactor Notification module.
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Services\Notifier\Contracts\BaseHandler;

class Reminder extends BaseHandler
{
    protected string $keyOption = 'reminder';

    public function send(): bool
    {
        if ($this->needsReminder()) {
            return false;
        }

        $this->createNotifications($this->getMainTeacher());

        $counter = 1;
        foreach ($this->getMentors() as $mentor) {
            $sendAt = now()->addMinutes($counter * $this->options->getNotificationDelay());
            $this->sendDelayedNotification(
                $mentor,
                $sendAt,
                static fn (Topic $topic) => ! $topic->status->isResolved() && ! $topic->status->isClosed()
            );
            $counter++;
        }

        return true;
    }

    public function needsReminder(): bool
    {
        return ! $this->options->exists()
            || $this->topic->status->isResolved()
            || $this->topic->status->isClosed();
    }
}
