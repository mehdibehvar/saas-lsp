<?php

namespace App\Modules\Support\Events;

use App\Modules\Gamification\Contract\GamificationEvent;
use App\Core\User\Entities\User;
use Illuminate\Queue\SerializesModels;
use App\Modules\Support\Entities\Reply;

class TopicReplied implements GamificationEvent
{
    use SerializesModels;

    public function __construct(public Reply $reply, public User $replier)
    {
    }

    public static function toPersian(): string
    {
        return 'ایجاد رپلای پشتیبانی جدید';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function requiredConditions(): array
    {
        return [];
    }
}
