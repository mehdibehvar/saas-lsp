<?php

namespace App\Core\User\Events;

use App\Core\General\Contracts\Events\TargetUsers as AvailableUsersContract;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\User\Entities\User;

class UserRegistered extends BaseBusinessEvent
{
    public function __construct(
        public User $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'عضویت کاربر جدید';
    }

    public static function entityVarName(): string
    {
        return 'user';
    }

    public static function targetUsers(): AvailableUsersContract
    {
        return (new TargetUsers())
            ->addTargetUserItem(
                'users.id',
                new TargetUserItem(
                    'کاربر ثبت نام شده',
                    static function (self $event) {
                        return $event->user;
                    }
                ),
            )
        ;
    }
}
