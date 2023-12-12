<?php

namespace App\Modules\Support\Events;

use App\Core\Access\Entities\Role;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Utilities\UrlParser;
use App\Modules\Support\Entities\Reply;
use App\Core\User\Entities\User;

class TopicVerified extends BaseBusinessEvent
{
    public function __construct(public Reply $reply, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'حل شدن تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function conditions(): array
    {
        return [
            'solved_in_max_minutes' => [
                'label' => 'حداکثر در X دقیقه حل شده باشد',
                'input_type' => 'number',
                'callback' => function (self $event, array $conditions) {
                    return $event->reply->replied_at <= $event->reply->topic->created_at->addHours($conditions['solved_in_max_minutes']);
                },
            ],
            'role' => [
                'label' => 'برای نقش کاربری خاص',
                'input_type' => 'select',
                'choices' => Role::query()->pluck('name_fa', 'name_en')->toArray(),
                'callback' => function (self $event, array $conditions) {
                    return in_array($conditions['role'], $event->user->roles);
                },
            ],
        ];
    }

    public static function customVariables(): array
    {
        return [
            'topic.title' => function (self $event) {
                return $event->reply->topic->title;
            },
            'topic.creator.display_name' => function (self $event) {
                return $event->reply->topic->creator->display_name;
            },
            'reply.replier.display_name' => function (self $event) {
                return $event->user->display_name;
            },
            'topic.url' => function (self $event) {
                return UrlParser::parse($event->reply->topic, setting('support_topic_url_variabled'));
            }
        ];
    }
}
