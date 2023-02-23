<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;

class TopicClosed implements BusinessEvent
{
    public function __construct(public Topic $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'بستن تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'topic';
    }

    public static function gamificationConditions(): array
    {
        return [];
    }


    public static function notificationConditions(): array
    {
        return [];
    }
}
