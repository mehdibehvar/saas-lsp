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

namespace App\Core\Notify\Utilities;

use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\Channel;
use App\Core\User\Entities\User;

class NotificationChecker
{
    public static function isPossibleToSendNotification(
        Channel $notifyChannel,
        User    $user
    ): bool {
        if ($notifyChannel->needsMobile() && $user->hasMobile()) {
            return true;
        }

        return $notifyChannel->isMail() && $user->hasEmail();
    }
}
