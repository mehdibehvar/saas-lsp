<?php

namespace App\Modules\Support\Events;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Shared\Contract\BaseGamificationEvent;
use App\Modules\Support\Entities\Topic;

class TopicDisliked extends BaseGamificationEvent
{
    public function __construct(public Topic $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'دوست نداشتن تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'topic';
    }

    public static function requiredConditions(): array
    {
        return [
            'antiAction' => TopicLiked::class,
            'label' => 'درصورت dislike واحد های اختصاص داده شده مرتبط حذف خواهد شد.',
        ];
    }
}
