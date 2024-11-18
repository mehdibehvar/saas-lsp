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

namespace App\Core\Notify\Utilities;

use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\User\Entities\User;

class Recipient
{
    public static function getRecipientData(
        NotificationRecipient|NotificationRecipientDto $notification
    ): array {
        if ($notification instanceof NotificationRecipientDto) {
            return $notification->getRecipientData();
        }

        return $notification->all_recipient_data;
    }

    public static function getRecipientDataFromUser(User $user): array
    {
        return [
            'id'            => $user->id,
            'full_name'     => $user->full_name,
            'display_name'  => $user->display_name,
            'real_name'     => $user->real_name,
            'username'      => $user->username,
            'email'         => $user->email,
            'mobile'        => $user->mobile,
            'national_code' => $user->national_code,
            'gender'        => $user->gender,
            'birth_date'    => $user->birth_date,
            'city'          => $user->city,
            'avatar_url'    => $user->avatar_url,
        ];
    }
}
