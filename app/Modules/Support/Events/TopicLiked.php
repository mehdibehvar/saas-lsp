<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;

class TopicLiked extends BaseBusinessEvent
{
    public function __construct(public Topic $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return ' لایک تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'topic';
    }

    public static function gamificationConditions(): array
    {
        return [
            'min_like_count' => [
                'label' => 'حداقل تعداد لایک',
                'input_type' => 'number',
                'callback' => function (self $event, array $conditions) {
                    return $event->topic->likes >= $conditions['min_like_count'];
                },
            ],
            'reply_creator_be_rated' => [
                'label' => 'لایک صاحب تاپیک محاسبه شود؟',
                'input_type' => 'select',
                'choices' => ['false' => 'خیر', 'true' => 'بله'],
                'callback' => function (self $event, array $conditions) {
                    $replyCreatorBeRated = $conditions['reply_creator_be_rated'] === 'true';
                    $likeCount = $conditions['like_count'] ?? 1;

                    return $replyCreatorBeRated ||
                        $event->topic->likes >= ($likeCount + 1) ||
                        ! in_array($event->user->id, $event->topic->likes_log->allIds());
                },
            ],
        ];
    }

    public static function notificationConditions(): array
    {
        return [
            'who_liked_it' => [
                'label' => 'درصورتی که لایک کننده فلانی باشد',
                'input_type' => 'select',
                'choices' => User::query()->pluck('display_name', 'id')->toArray(),
                'callback' => function (self $event, array $conditions) {
                    return $event->user->id == $conditions['who_liked_it'];
                },
            ]
        ];
    }
}
