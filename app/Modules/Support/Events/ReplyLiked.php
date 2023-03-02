<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;

class ReplyLiked extends BaseBusinessEvent
{
    public function __construct(public Reply $reply, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'لایک پاسخ تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function conditions(): array
    {
        return [
            'like_count' => [
                'label' => 'حداقل تعداد لایک',
                'input_type' => 'number',
                'callback' => function (self $event, array $conditions) {
                    return $event->topic->likes >= $conditions['like_count'];
                },
            ],
            'reply_creator_be_rated' => [
                'label' => 'لایک صاحب پاسخ محاسبه شود؟',
                'input_type' => 'select',
                'choices' => ['false' => 'خیر', 'true' => 'بله'],
                'callback' => function (self $event, array $conditions) {
                    $replyCreatorBeRated = $conditions['reply_creator_be_rated'] === 'true';
                    $likeCount = $conditions['like_count'] ?? 1;

                    return $replyCreatorBeRated ||
                        $event->reply->likes >= ($likeCount + 1) ||
                        ! in_array($event->user->id, $event->reply->likes_log->allIds());
                },
            ],
        ];
    }

    public static function customVariables(): array
    {
        return [
            'reply.topic.title' => function (self $event) {
                return $event->reply->topic->title;
            },
        ];
    }
}
