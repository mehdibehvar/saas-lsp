<?php

namespace App\Modules\Support\Events;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Shared\Contract\BaseGamificationEvent;
use App\Modules\Support\Entities\Topic;

class TopicClosed extends BaseGamificationEvent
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
}
