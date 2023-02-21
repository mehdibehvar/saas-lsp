<?php

namespace App\Modules\Support\Events;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Shared\Contract\BaseGamificationEvent;
use App\Modules\Support\Entities\Reply;

class ReplyDisliked extends BaseGamificationEvent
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
        return [
            'antiAction' => ReplyLiked::class,
            'label' => 'درصورت dislike واحد های اختصاص داده شده مرتبط حذف خواهد شد.',
        ];
    }
}
