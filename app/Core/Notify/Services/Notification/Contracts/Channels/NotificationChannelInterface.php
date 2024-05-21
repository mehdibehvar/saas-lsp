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

namespace App\Core\Notify\Services\Notification\Contracts\Channels;

use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;

interface NotificationChannelInterface
{
    public function send(
        NotificationRecipientDto|NotificationRecipient $notification,
        BaseNotificationTemplate                       $template
    ): mixed;
}
