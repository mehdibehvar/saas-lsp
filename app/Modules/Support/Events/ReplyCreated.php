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

use App\Core\Access\Entities\Role;
use App\Core\General\Contracts\Events\TargetUsers;
use App\Core\General\Contracts\Events\ActionConditions as ConditionsContract;
use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\ActionCondition;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;

final class ReplyCreated extends SupportEvent
{
    public function __construct(
        public Topic $topic,
        public Reply $reply,
        public User $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'ایجاد رپلای پشتیبانی جدید';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function actionConditions(): ConditionsContract
    {
        return parent::actionConditions()
            ->addActionCondition(
                'topic_creator_be_rated',
                new ActionCondition(
                    label: 'به پاسخ های صاحب تاپیک امتیاز داده شود؟',
                    inputType: 'select',
                    callback: static function (self $event, array $conditions) {
                        $topicCreatorBeRated = $conditions['topic_creator_be_rated'] === 'true';

                        return $topicCreatorBeRated || $event->reply->topic->creator_id !== $event->reply->replier_id;
                    },
                    choices: [
                               'false' => 'خیر',
                               'true' => 'بله',
                           ]
                )
            )
            ->addActionCondition(
                'user_role',
                new ActionCondition(
                    label: 'فقط برای نقش کاربری',
                    inputType: 'select',
                    callback: static function (self $event, array $conditions) {
                        return $event->user->hasRole($conditions['user_role']);
                    },
                    choices: Role::query()
                               ->pluck('name_en', 'name_en')
                               ->toArray()
                )
            )
        ;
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
