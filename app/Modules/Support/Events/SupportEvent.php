<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\General\Utilities\UrlParser;

abstract class SupportEvent extends BaseBusinessEvent
{
    public static function customVariables(): array
    {
        return array_merge(
            parent::customVariables(),
            [
                '#topic.title#' => function (self $event) {
                    return $event->topic->title;
                },
                '#topic.creator.display_name#' => function (self $event) {
                    return $event->topic->creator->display_name;
                },
                '#topic.url#' => function (self $event) {
                    return UrlParser::parse($event->topic, setting('support_topic_url_variabled'));
                }
            ]
        );
    }

    public static function targetUsers(): TargetUsers
    {
        return parent::targetUsers()
            ->put(
                'support_topics.creator_id',
                new TargetUserItem(
                    label: 'ایجاد کننده تایپک',
                    callback: static function (self $event) {
                        return $event->topic->creator;
                    },
                )
            )
            ->put(
                'support_topics.resolved_by',
                new TargetUserItem(
                    label: 'کاربری که تاپیک را حل کرده',
                    callback: static function (self $event) {
                        return $event->topic->resolver;
                    },
                )
            )
            ->put(
                'support_topics.first_replied_by',
                new TargetUserItem(
                    label: 'کاربری که اولین پاسخ را داده',
                    callback: static function (self $event) {
                        return $event->topic->firstReplier;
                    },
                )
            )
            ->put(
                'support_topics.last_replied_by',
                new TargetUserItem(
                    label: 'کاربری که آخرین پاسخ را داده',
                    callback: static function (self $event) {
                        return $event->topic->lastReplier;
                    },
                )
            )
            ->put(
                'support_topics.deleted_by',
                new TargetUserItem(
                    label: 'کاربری که تاپیک را حذف کرده',
                    callback: static function (self $event) {
                        return $event->topic->deleteByUser;
                    },
                )
            )
        ;
    }

}
