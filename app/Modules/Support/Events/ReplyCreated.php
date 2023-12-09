<?php

namespace App\Modules\Support\Events;

use App\Core\Access\Entities\Role;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Utilities\UrlParser;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Entities\Reply;

class ReplyCreated extends BaseBusinessEvent
{
    public function __construct(public Topic $topic, public Reply $reply, public User $user)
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

    public static function conditions(): array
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
            'user_role' => [
                'label' => 'فقط برای نقش کاربری',
                'input_type' => 'select',
                'choices' => Role::query()->pluck('name_fa', 'name_en')->toArray(),
                'callback' => function (self $event, array $conditions) {
                    return $event->user->hasRole($conditions['user_role']);
                }
            ]
        ];
    }

    public static function customVariables(): array
    {
        return [
            'topic.title' => function (self $event) {
                return $event->topic->title;
            },
            'topic.creator.display_name' => function (self $event) {
                return $event->topic->creator->display_name;
            },
            'topic.url' => function (self $event) {
                return UrlParser::parse($event->topic, setting('support_topic_url_variabled'));
            }
        ];
    }
}
