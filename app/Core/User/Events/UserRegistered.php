<?php

namespace App\Core\User\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;

class UserRegistered extends BaseBusinessEvent
{
    public function __construct(public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'عضویت کاربر جدید';
    }

    public static function entityVarName(): string
    {
        return 'user';
    }
}
