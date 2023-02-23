<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Gamification\Shared\Contract\GamificationEvent;
use App\Modules\Support\Entities\Reply;

class ReplyDisliked implements BusinessEvent, GamificationEvent
{
    public function __construct(public Reply $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'دیسلایک پاسخ تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function gamificationConditions(): array
    {
        return [
            'antiAction' => ReplyLiked::class,
            'label' => 'درصورت دیسلایک واحد های اختصاص داده شده مرتبط حذف خواهد شد.',
        ];
    }
}
