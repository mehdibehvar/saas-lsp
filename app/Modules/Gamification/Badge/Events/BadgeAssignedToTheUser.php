<?php

namespace App\Modules\Gamification\Badge\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Gamification\Badge\Entities\Badge;

class BadgeAssignedToTheUser extends BaseBusinessEvent
{
    public function __construct(public Badge $badge, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'اختصاص نشان به کاربر';
    }

    public static function entityVarName(): string
    {
        return 'badge';
    }
}
