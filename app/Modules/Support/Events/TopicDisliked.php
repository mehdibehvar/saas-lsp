<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Utilities\UrlParser;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;

class TopicDisliked extends BaseBusinessEvent
{
    public function __construct(public Topic $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'دیسلایک تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'topic';
    }

    public static function conditions(): array
    {
        return [
            'antiAction' => TopicLiked::class,
            'label' => 'درصورت دیسلایک واحد های اختصاص داده شده مرتبط حذف خواهد شد.',
        ];
    }

    public static function customVariables(): array
    {
        return [
            'topic.title' => function(self $event) {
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
