<?php

namespace App\Modules\Support\Events;

use App\Modules\Gamification\Shared\Contract\BaseGamificationEvent;
use App\Core\User\Entities\User;
use Illuminate\Queue\SerializesModels;
use App\Modules\Support\Entities\Reply;

class ReplyCreated extends BaseGamificationEvent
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
        return [
            'topic_creator_be_rated' => [
                'label' => 'به پاسخ های صاحب تاپیک امتیاز داده شود؟',
                'input_type' => 'select',
                'choices' => ['false' => 'خیر', 'true' => 'بله'],
                'callback' => function (self $event, array $conditions) {
                    $topicCreatorBeRated = $conditions['topic_creator_be_rated'] === 'true';

                    return $topicCreatorBeRated || $event->reply->topic->creator_id != $event->reply->replier_id;
                },
            ],
        ];
    }
}
