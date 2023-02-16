<?php

namespace App\Modules\Support\Events;

use App\Modules\Gamification\Contract\GamificationEvent;
use App\Modules\Support\Entities\Topic;

class TopicDeleted implements GamificationEvent
{
    public function __construct(public Topic $topic)
    {
    }

    public static function toPersian(): string
    {
        return 'حذف تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'topic';
    }

    public static function requiredConditions(): array
    {
        return ['antiAction' => TopicCreated::class];
    }
}
