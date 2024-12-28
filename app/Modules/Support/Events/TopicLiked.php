<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\ActionConditions as ConditionsContract;
use App\Core\General\Services\BusinessEvent\ActionCondition;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;

final class TopicLiked extends SupportEvent
{
    public function __construct(
        public Topic $topic,
        public User $user
    ) {
    }

    public static function toPersian(): string
    {
        return ' لایک تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'topic';
    }

    public static function actionConditions(): ConditionsContract
    {
        return parent::actionConditions()
            ->addActionCondition(
                'min_like_count',
                new ActionCondition(
                    label: 'حداقل تعداد لایک',
                    inputType: 'number',
                    callback: static function (self $event, array $conditions) {
                        return $event->topic->likes >= $conditions['min_like_count'];
                    }
                )
            )
            ->addActionCondition(
                'reply_creator_be_rated',
                new ActionCondition(
                    label: 'لایک صاحب تاپیک محاسبه شود؟',
                    inputType: 'select',
                    callback: static function (self $event, array $conditions) {
                        $replyCreatorBeRated = $conditions['reply_creator_be_rated'] === 'true';
                        $likeCount = $conditions['like_count'] ?? 1;

                        return $replyCreatorBeRated
                            || $event->topic->likes >= $likeCount
                            || ! \in_array($event->user->id, $event->topic->likes_log->allIds(), true);
                    },
                    choices: [
                       'false' => 'خیر',
                       'true' => 'بله',
                   ]
                )
            )
        ;
    }
}
