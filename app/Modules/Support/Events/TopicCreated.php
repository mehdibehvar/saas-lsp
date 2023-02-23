<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Gamification\Shared\Contract\GamificationEvent;
use Illuminate\Queue\SerializesModels;
use App\Modules\Support\Entities\Topic;

class TopicCreated implements BusinessEvent, GamificationEvent
{
    use SerializesModels;

    public function __construct(public Topic $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'ایجاد تاپیک پشتیبانی جدید';
    }

    public static function entityVarName(): string
    {
        return 'topic';
    }

    public static function gamificationConditions(): array
    {
        return [];
    }
}
