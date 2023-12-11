<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Utilities\UrlParser;

abstract class SupportEvent extends BaseBusinessEvent
{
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
