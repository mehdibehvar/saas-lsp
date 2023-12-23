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

namespace App\Modules\Support\Listeners;

use App\Modules\Support\Events\ReplyCreated;
use App\Modules\Support\Events\TopicCreated;
use App\Modules\Support\Services\Notifier\TopicNotificationManager;

class SendTopicNotifications
{
    public function handle(ReplyCreated|TopicCreated $event): void
    {
        (new TopicNotificationManager($event->topic))->handle();
    }
}
