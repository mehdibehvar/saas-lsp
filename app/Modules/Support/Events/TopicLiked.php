<?php

namespace App\Core\General\Services\Like\Events;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Contract\GamificationEvent;
use App\Modules\Support\Entities\Topic;

class TopicLiked implements GamificationEvent
{
    public function __construct(public Topic $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'پسندیدن تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'topic';
    }

    public static function requiredConditions(): array
    {
        return [
            'like_count' => [
                'label' => 'حداقل تعداد لایک',
                'input_type' => 'number',
                'callback' => function (self $event, $likeCount) {
                    return $event->topic->likes >= $likeCount;
                }
            ]
        ];
    }
}
