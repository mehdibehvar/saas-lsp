<?php

namespace App\Modules\Support\Events;

use App\Core\Access\Entities\Role;
use App\Core\General\Contracts\Events\TargetUsers;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Contracts\Events\ActionConditions as ConditionsContract;
use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\ActionCondition;
use App\Core\General\Utilities\UrlParser;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;

final class TopicVerified extends BaseBusinessEvent
{
    public function __construct(
        public Topic $topic,
        public Reply $reply,
        public User  $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'حل شدن تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function actionConditions(): ConditionsContract
    {
        return parent::actionConditions()
            ->addActionCondition(
                'solved_in_max_minutes',
                new ActionCondition(
                    label: 'حداکثر در X دقیقه حل شده باشد',
                    inputType: 'number',
                    callback: static function (self $event, array $conditions) {
                        return $event->reply->replied_at <= $event->reply
                                ->topic
                                ->created_at
                                ->addHours($conditions['solved_in_max_minutes']);
                    },
                )
            )
            ->addActionCondition(
                'role',
                new ActionCondition(
                    label: 'برای نقش کاربری خاص',
                    inputType: 'number',
                    callback: static function (self $event, array $conditions) {
                        return in_array($conditions['role'], $event->user->roles);
                    },
                    choices: Role::query()
                               ->pluck('name_fa', 'name_en')
                               ->toArray()
                )
            )
        ;
    }

    public static function customVariables(): array
    {
        return [
            '#topic.title#' => function (self $event) {
                return $event->reply->topic->title;
            },
            '#topic.creator.display_name#' => function (self $event) {
                return $event->reply->topic->creator->display_name;
            },
            '#reply.replier.display_name#' => function (self $event) {
                return $event->user->display_name;
            },
            '#topic.url#' => function (self $event) {
                return UrlParser::parse($event->reply->topic, setting('support_topic_url_variabled'));
            }
        ];
    }

    public static function targetUsers(): TargetUsers
    {
        return parent::targetUsers()
            ->addTargetUserItem(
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
