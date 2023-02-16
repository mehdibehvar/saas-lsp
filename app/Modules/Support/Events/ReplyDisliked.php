<?php

namespace App\Core\General\Services\Like\Events;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Contract\GamificationEvent;
use App\Modules\Support\Entities\Reply;

class ReplyDisliked implements GamificationEvent
{
    public function __construct(public Reply $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'دوست نداشتن پاسخ تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function requiredConditions(): array
    {
        return ['antiAction' => ReplyLiked::class];
    }
}
