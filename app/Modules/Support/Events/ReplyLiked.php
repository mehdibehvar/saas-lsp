<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Services\BusinessEvent\ActionCondition;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;

final class ReplyLiked extends BaseBusinessEvent
{
    public function __construct(
        public Reply $reply,
        public User $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'لایک پاسخ تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function actionConditions(): ActionConditions
    {
        return parent::actionConditions()
            ->put(
                'min_price',
                new ActionCondition(
                    label: 'حداقل تعداد لایک',
                    inputType: 'number',
                    callback: static function (self $event, array $conditions) {
                        return $event->topic->likes >= $conditions['like_count'];
                    },
                )
            )
            ->put(
                'min_price',
                new ActionCondition(
                    label: 'لایک صاحب پاسخ محاسبه شود؟',
                    inputType: 'select',
                    callback: static function (self $event, array $conditions) {
                        $replyCreatorBeRated = $conditions['reply_creator_be_rated'] === 'true';
                        $likeCount = $conditions['like_count'] ?? 1;

                        return $replyCreatorBeRated
                            || $event->reply->likes >= $likeCount
                            || ! \in_array($event->user->id, $event->reply->likes_log->allIds());
                    },
                    choices: ['false' => 'خیر', 'true' => 'بله'],
                )
            )
        ;
    }

    public static function customVariables(): array
    {
        return array_merge(
            parent::customVariables(),
            [
                '#reply.topic.title#' => function (self $event) {
                    return $event->reply->topic->title;
                },
            ]
        );
    }

    public static function targetUsers(): TargetUsers
    {
        return parent::targetUsers()
            ->put(
                'support_replies.replier_id',
                new TargetUserItem(
                    label: 'ایجاد کننده رپلای',
                    callback: static function (self $event) {
                        return $event->reply->replier;
                    },
                )
            )
        ;
    }
}
